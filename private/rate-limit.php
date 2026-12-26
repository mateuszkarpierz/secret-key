<?php
// SPDX-License-Identifier: MIT
// Copyright (c) 2026 Mateusz Karpierz (karpierz.me)
// ════════════════════════════════════════════════════════
//  rate-limit.php — trwały rate-limiting niezależny od sesji/cookies
//
//  W przeciwieństwie do liczników trzymanych w $_SESSION, dane tutaj
//  żyją w pliku na serwerze i są kluczowane po IP / nazwie użytkownika.
//  Atakujący nie może ich "zresetować" czyszcząc ciasteczka —
//  jedyny sposób na reset to upłynięcie okna czasowego (np. 15 minut).
// ════════════════════════════════════════════════════════

define('RATE_LIMIT_FILE', __DIR__ . '/rate_limits.json');

/**
 * Otwiera plik z licznikami na wyłączność (LOCK_EX), wykonuje na nim
 * podaną operację i zapisuje wynik. Gwarantuje brak race condition
 * przy równoczesnych żądaniach (np. wielu próbach logowania naraz).
 *
 * @param callable $mutator function(array $data): array — zwraca zmodyfikowane dane
 * @return array Dane po modyfikacji
 */
function rlWithLock(callable $mutator): array {
    // 'c+' — utwórz plik jeśli nie istnieje, nie ucinaj zawartości przy otwarciu
    $fp = fopen(RATE_LIMIT_FILE, 'c+');
    if ($fp === false) {
        // Nie powinno się zdarzyć przy poprawnych uprawnieniach katalogu private/,
        // ale w razie czego nie chcemy wywalać się fatalnym błędem logowania.
        return $mutator([]);
    }

    flock($fp, LOCK_EX);

    // Czytamy bezpośrednio z uchwytu pliku (stream_get_contents), a NIE przez
    // filesize() + fread(). filesize() korzysta z cache'u stat() PHP, który pod
    // PHP-FPM (workery wielokrotnego użytku) potrafi zwrócić nieaktualny rozmiar
    // między żądaniami — prowadząc do ucięcia odczytu i utraty zapisanych liczników.
    $raw  = stream_get_contents($fp);
    $data = json_decode($raw, true);
    if (!is_array($data)) {
        $data = [];
    }

    $data = $mutator($data);

    // Czyszczenie wygasłych wpisów przy każdym zapisie — bez tego plik rośnie o jeden
    // klucz na każdy IP/login, który kiedykolwiek wykonał próbę (a każde żądanie czyta
    // i zapisuje cały plik pod LOCK_EX). Wpis wygasł, gdy minęło jego okno ('win');
    // dla starszych wpisów bez 'win' przyjmujemy 3600 s (najdłuższe okno w aplikacji).
    // To ten sam warunek, po którym i tak liczenie zaczynałoby się od zera.
    $now = time();
    foreach ($data as $k => $e) {
        if (!is_array($e) || !isset($e['since'])) {
            unset($data[$k]);
            continue;
        }
        $win = isset($e['win']) ? (int) $e['win'] : 3600;
        if ($now - (int) $e['since'] > $win) {
            unset($data[$k]);
        }
    }

    ftruncate($fp, 0);
    rewind($fp);
    fwrite($fp, json_encode($data));
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);

    return $data;
}

/**
 * Sprawdza i zwiększa licznik prób dla danego klucza (np. IP lub username).
 * Okno czasowe liczone jest od pierwszej próby w danej serii.
 *
 * @param string $key           Unikalny identyfikator licznika (np. 'ip_' . md5($ip))
 * @param int    $maxAttempts   Maksymalna dozwolona liczba prób w oknie
 * @param int    $windowSeconds Długość okna czasowego w sekundach
 * @return array ['blocked' => bool, 'count' => int]
 *               Jeśli 'blocked' === true, licznik NIE został zwiększony
 *               (żeby kolejne próby w trakcie blokady nie przedłużały jej w nieskończoność).
 */
function rateLimitCheckAndIncrement(string $key, int $maxAttempts, int $windowSeconds): array {
    $result = ['blocked' => false, 'count' => 0];

    rlWithLock(function (array $data) use ($key, $maxAttempts, $windowSeconds, &$result): array {
        $now   = time();
        $entry = $data[$key] ?? ['count' => 0, 'since' => $now];

        // Okno czasowe minęło — zacznij liczyć od nowa
        if ($now - $entry['since'] > $windowSeconds) {
            $entry = ['count' => 0, 'since' => $now];
        }
        $entry['win'] = $windowSeconds; // długość okna — potrzebna do czyszczenia wygasłych wpisów

        if ($entry['count'] >= $maxAttempts) {
            $result['blocked'] = true;
            $result['count']   = $entry['count'];
            $data[$key] = $entry;
            return $data;
        }

        $entry['count']++;
        $data[$key] = $entry;
        $result['blocked'] = false;
        $result['count']   = $entry['count'];
        return $data;
    });

    return $result;
}

/**
 * Tylko sprawdza licznik (NIE zwiększa go). Służy do limitów, które mają liczyć wyłącznie
 * zdarzenia zakończone sukcesem (np. wysłany SMS): najpierw rateLimitPeek(), po sukcesie rateLimitHit().
 *
 * @return array ['blocked' => bool, 'count' => int, 'retry_after' => int sekund do końca blokady]
 */
function rateLimitPeek(string $key, int $maxAttempts, int $windowSeconds): array {
    $result = ['blocked' => false, 'count' => 0, 'retry_after' => 0];

    rlWithLock(function (array $data) use ($key, $maxAttempts, $windowSeconds, &$result): array {
        $now   = time();
        $entry = $data[$key] ?? null;
        if ($entry === null || $now - (int) $entry['since'] > $windowSeconds) {
            return $data; // brak wpisu albo okno minęło — nic nie jest zablokowane
        }
        $result['count'] = (int) $entry['count'];
        if ($entry['count'] >= $maxAttempts) {
            $result['blocked']     = true;
            $result['retry_after'] = max(0, $windowSeconds - ($now - (int) $entry['since']));
        }
        return $data;
    });

    return $result;
}

/**
 * Zwiększa licznik o 1 bez sprawdzania limitu (parą do rateLimitPeek()).
 * Okno liczone jest od pierwszego zdarzenia w serii, tak jak w rateLimitCheckAndIncrement().
 */
function rateLimitHit(string $key, int $windowSeconds): void {
    rlWithLock(function (array $data) use ($key, $windowSeconds): array {
        $now   = time();
        $entry = $data[$key] ?? ['count' => 0, 'since' => $now];
        if ($now - (int) $entry['since'] > $windowSeconds) {
            $entry = ['count' => 0, 'since' => $now];
        }
        $entry['win'] = $windowSeconds;
        $entry['count']++;
        $data[$key] = $entry;
        return $data;
    });
}

/**
 * Zeruje licznik dla danego klucza (np. po udanym logowaniu).
 */
function rateLimitReset(string $key): void {
    rlWithLock(function (array $data) use ($key): array {
        unset($data[$key]);
        return $data;
    });
}
