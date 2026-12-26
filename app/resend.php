<?php
// SPDX-License-Identifier: MIT
// Copyright (c) 2026 Mateusz Karpierz (karpierz.me)
// ════════════════════════════════════════════════════════
//  resend.php — ponowne wysłanie kodu 2FA
// ════════════════════════════════════════════════════════

ob_start();
require_once 'auth.php';

ob_clean();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => t('http_method_not_allowed')]);
    exit;
}

$csrfToken = trim($_POST['csrf_token'] ?? '');
if (!validateCsrfToken($csrfToken)) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => t('resend_bad_session')]);
    exit;
}

// Musi istnieć pending_2fa — czyli użytkownik przeszedł krok 1
if (empty($_SESSION['pending_2fa']) || empty($_SESSION['pending_username'])) {
    echo json_encode(['status' => 'error', 'message' => t('resend_session_expired')]);
    exit;
}

// Sprawdź cooldown po stronie serwera
$elapsed = time() - ($_SESSION['sms_sent_at'] ?? 0);
if ($elapsed < RESEND_COOLDOWN) {
    $wait = RESEND_COOLDOWN - $elapsed;
    echo json_encode(['status' => 'error', 'message' => t('resend_wait_seconds', $wait)]);
    exit;
}

// Sprawdź limit resendów na sesję
$resendCount = $_SESSION['resend_count'] ?? 0;
if ($resendCount >= 3) {
    echo json_encode(['status' => 'error', 'message' => t('resend_limit_reached')]);
    exit;
}

$username = $_SESSION['pending_username'];
$ip       = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

$person = findPersonByLogin($username);
$phoneCc = $person['phone_cc'] ?? null;
$phone   = $person['phone'] ?? null;
if (!$phone || !$phoneCc) {
    echo json_encode(['status' => 'error', 'message' => t('resend_config_error')]);
    exit;
}
$phoneFull = $phoneCc . $phone;

// Limit SMS-ów na konto (wspólny z logowaniem, nie zależy od sesji)
$smsLimit = rateLimitPeek(smsSendKey($username), SMS_SEND_MAX, SMS_SEND_WINDOW);
if ($smsLimit['blocked']) {
    sk_log("2FA SMS LIMIT (resend): '$username' — limit " . SMS_SEND_MAX . " SMS-ów na " . (SMS_SEND_WINDOW / 60) . " min osiągnięty IP: $ip");
    echo json_encode(['status' => 'error', 'message' => t('sms_limit_reached')]);
    exit;
}

// Wygeneruj nowy kod i wyślij
$code      = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
$smsResult = sendSmsCode($phoneFull, $code);

if ($smsResult !== true) {
    sk_log("2FA RESEND ERROR: '$username' ($phoneFull) — $smsResult");
    echo json_encode(['status' => 'error', 'message' => t('resend_sms_failed')]);
    exit;
}

rateLimitHit(smsSendKey($username), SMS_SEND_WINDOW); // liczymy tylko udane wysyłki

// Zaktualizuj kod, czas wygaśnięcia i timestamp wysłania w sesji
$_SESSION['2fa_code']     = $code;
$_SESSION['2fa_expires']  = time() + TWO_FA_TTL;
$_SESSION['2fa_attempts'] = 0;
$_SESSION['sms_sent_at']  = time();
$_SESSION['resend_count'] = ($resendCount + 1);

sk_log("2FA RESENT: " . ($person['first_name'] ?? $username) . " ('$username') IP: $ip");

echo json_encode(['status' => 'ok']);
