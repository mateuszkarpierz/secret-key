<div align="center">

<img src="img/secret-key-logo.svg" width="380" alt="Secret Key Logo">

</div>

---

<p align="center">
  <kbd>🇵🇱 Polski</kbd> •
  <a href="i18n/readme_i18n/README_EN.md">🇬🇧 English</a> •
  <a href="i18n/readme_i18n/README_ES.md">🇪🇸 Español</a> •
  <a href="i18n/readme_i18n/README_DE.md">🇩🇪 Deutsch</a> •
  <a href="i18n/readme_i18n/README_PT_BR.md">🇧🇷 Português (Brasil)</a> •
  <a href="i18n/readme_i18n/README_FR.md">🇫🇷 Français</a> •
  <a href="i18n/readme_i18n/README_ZH.md">🇨🇳 简体中文</a> •
  <a href="i18n/readme_i18n/README_AR.md">🇸🇦 العربية</a> •
  <a href="i18n/readme_i18n/README_HI.md">🇮🇳 हिन्दी</a> •
  <a href="i18n/readme_i18n/README_JA.md">🇯🇵 日本語</a> •
  <a href="i18n/readme_i18n/README_RU.md">🇷🇺 Русский</a> •
  <a href="i18n/readme_i18n/README_UK.md">🇺🇦 Українська</a>
</p>

---

<div align="center">

### Kryptograficzny system awaryjnego dostępu do bazy haseł

<br>

[![PHP](https://img.shields.io/badge/PHP-8%2B-7c3aed?style=flat-square&logo=php&logoColor=white)](https://php.net)
[![Zero SQL](https://img.shields.io/badge/Baza_danych-Zero_SQL-4ade80?style=flat-square)](#stack)
[![Self-hosted](https://img.shields.io/badge/Hosting-Self--hosted-c084fc?style=flat-square)](#instalacja)
[![2FA](https://img.shields.io/badge/2FA-SMS_·_SMSPlanet-38bdf8?style=flat-square)](#bezpieczeństwo)
[![Shamir](https://img.shields.io/badge/Kryptografia-Shamir_SSS-f472b6?style=flat-square)](#algorytm-shamira)
[![License](https://img.shields.io/badge/Licencja-MIT-818cf8?style=flat-square)](LICENSE)

<br>

**Co się stanie z Twoimi kontami po śmierci?**

Secret Key dzieli hasło główne do bazy haseł kryptograficznie między zaufane osoby.  
Nikt nie zna go samodzielnie. Dopiero razem, w uzgodnionym momencie, mogą je odtworzyć.

<br>

![Secret Key Demo](img/SecretKeyGif.gif)

<br>

[**→ Zobacz demo**](https://app.secretkey.website) &nbsp;·&nbsp; [**Strona projektu**](https://secretkey.website) &nbsp;·&nbsp; [**Dokumentacja**](https://secretkey.website/docs)

</div>

---

## Spis treści

- 01 · 🔑 [Idea](#idea)
- 02 · ⚙️ [Jak to działa](#jak-to-działa)
- 03 · 🎬 [Prezentacja systemu](#prezentacja-systemu)
- 04 · 💳 [Karta Secret Key](#karta-secret-key)
- 05 · 🔐 [Algorytm Shamira](#algorytm-shamira)
- 06 · 🏗️ [Architektura systemu](#architektura-systemu)
- 07 · 🛡️ [Bezpieczeństwo](#bezpieczeństwo)
- 08 · 🚀 [Instalacja](#instalacja)
- 09 · 📁 [Struktura plików](#struktura-plików)
- 10 · ❓ [FAQ](#faq)

---

## Idea

Każdy z nas ma dziesiątki haseł: do poczty, chmury ze zdjęciami, kodów 2FA, kryptowalut. **Co się z nimi stanie po naszej śmierci?** Banki i spadek mają własną drogę prawną, ale poczta, chmura czy krypto trzymane na własnym kluczu często zostają zamknięte na zawsze.

Secret Key niczego nie przechowuje i nie odszyfrowuje sam: dzieli hasło główne do Twojej bazy haseł (np. KeePass, Bitwarden) między zaufane osoby. Plik bazy leży na Twoim serwerze, a bliscy mogą go pobrać dopiero po zebraniu kworum, potwierdzeniu SMS-em i 48-godzinnej blokadzie. Co jest w bazie, decydujesz Ty. Secret Key nie jest narzędziem prawnym i nie zastępuje testamentu ani postępowania spadkowego; uzupełnia je tam, gdzie prawo nie pomoże.

Secret Key rozwiązuje ten problem, tworząc bezpieczny plan awaryjny z dwoma gwarancjami:

| &nbsp; | Problem | Rozwiązanie |
|---|---|---|
| 🔐 | Nieautoryzowany dostęp **za życia** właściciela | Każda próba dostępu wymaga hasła + kodu SMS |
| 💀 | Bliscy bez dostępu do Twojej bazy haseł **po śmierci** | Wyznaczone osoby odtwarzają hasło główne algorytmem Shamira i pobierają plik bazy |

System jest **w pełni self-hosted**: hasła, udziały i pliki nie opuszczają Twojego serwera. Żadnej centralnej bazy danych ani chmury; poza własnym serwerem korzysta tylko z wysyłki SMS (SMSPlanet). Czcionki są hostowane lokalnie (od v3.2.0), więc przeglądarka nie łączy się z Google.

<a name="stack"></a>

```
Backend       PHP 8+, pliki flat (JSON + PHP config), zero SQL
Autoryzacja   bcrypt cost=10, 2FA SMS via SMSPlanet API
Kryptografia  Shamir Secret Sharing (secrets.js)
Frontend      Czysty HTML + JS, zero zależności JS (offline); czcionki hostowane lokalnie
```

---

## Jak to działa

W sytuacji kryzysowej wyznaczone osoby wykonują cztery kroki:

```
┌──────────────────────────────────────────────────────────────────────┐
│                                                                      │
│  01  ZEBRANIE        Min. 3 z 5 wyznaczonych osób                    │
│      ─────────       Każda ma kartę z fragmentem klucza              │
│                                                                      │
│  02  LOGOWANIE       Dane logowania z karty Secret Key               │
│      ──────────      + kod SMS na przypisany numer telefonu          │
│                                                                      │
│  03  UDZIAŁY         Każda osoba wpisuje swój fragment lub           │
│      ─────────       skanuje kod QR z karty                          │
│                                                                      │
│  04  DOSTĘP          Hasło odtworzone lokalnie w przeglądarce,      │
│      ────────        przy SECRET_HASH weryfikowane na Twoim serwerze │
│                                                                      │
└──────────────────────────────────────────────────────────────────────┘
```

**Bez telefonu przypisanego do konta logowanie jest niemożliwe**, nawet przy znajomości danych z karty.  
**Bez wymaganej liczby udziałów odtworzenie hasła jest matematycznie niemożliwe**, nawet przy dostępie do serwera.

---

## Prezentacja systemu

<p align="center">
  <a href="https://www.youtube.com/watch?v=omx7mpQD5-M" target="_blank">
    <img src="img/video-player.webp" alt="Zobacz wideo prezentujące system Secret Key" width="780">
  </a>
</p>

> [!TIP]
> 🔊 Film dostępny w wielu językach: kliknij ⚙️ w odtwarzaczu YouTube → **Napisy/Dźwięk (Audio track)**, aby wybrać język dubbingu lub włączyć napisy.

---

## Karta Secret Key

Każda wyznaczona osoba otrzymuje spersonalizowany nośnik z czterema elementami:

| Element | Opis |
|---|---|
| 🔑 **Login i hasło** | Unikalne dane dostępowe: każda osoba ma własne konto z przypisanym numerem telefonu |
| 🔢 **Udział Shamira** | Fragment klucza w formacie hex, jeden z pięciu, bezużyteczny bez pozostałych |
| ⊞ **Kod QR** | Ten sam udział zakodowany jako QR: skanowanie eliminuje błędy ręcznego przepisywania |
| 🌐 **Adres systemu** | URL własnej instancji Secret Key: prowadzi prosto do panelu logowania |

**Format nośnika jest dowolny**: wydruk na kartce, PDF, karta plastikowa. Ważne, aby zawierał powyższe cztery elementy.

---

## Algorytm Shamira

Secret Key używa biblioteki [`secrets.js`](https://github.com/grempe/secrets.js) (fork [amper5and/secrets.js](https://github.com/amper5and/secrets.js), zwendorowany przez [iancoleman.io/shamir](https://iancoleman.io/shamir/)) do podziału i rekonstrukcji sekretu.

> [!NOTE]
> Użyta biblioteka jest **identyczna z tą stosowaną przez [iancoleman.io/shamir](https://iancoleman.io/shamir/)**, więc format udziałów jest w pełni kompatybilny, co umożliwia niezależną weryfikację poza systemem.

### Podział i rekonstrukcja sekretu

```
Hasło główne: "MojeHasloDoKeePass2024!"
         │
         ▼  Podział na 5 udziałów (próg: 3)
         │
    ┌────┴──────────────────────────────────┐
    │                                       │
    │  S1: 801a3f9c2e4b7d1...  →  Osoba A   │  Każdy udział
    │  S2: 802c8f1a5e9b3d7...  →  Osoba B   │  jest bezużyteczny
    │  S3: 803e2a7f4c1b9d5...  →  Osoba C   │  bez wymaganej
    │  S4: 804b6d3e8f2a1c9...  →  Osoba D   │  liczby pozostałych
    │  S5: 805d9f7b2e4c3a1...  →  Osoba E   │
    │                                       │
    └────┬──────────────────────────────────┘
         │
         ▼  Rekonstrukcja: wystarczą dowolne 3 z 5
         │
    S1 + S2 + S3  →  "MojeHasloDoKeePass2024!"  ✓
    S2 + S4 + S5  →  "MojeHasloDoKeePass2024!"  ✓
    S1            →  brak informacji o sekrecie  ✗
```

### Właściwości kryptograficzne

Sekret jest zakodowany jako wyraz wolny wielomianu nad ciałem GF(2⁸). Każdy udział to punkt na tym wielomianie: znając wymaganą liczbę punktów można go jednoznacznie odtworzyć interpolacją Lagrange'a:

```
f(x) = a₀ + a₁x + a₂x² + ... + aₖ₋₁xᵏ⁻¹  (mod p)
```

> [!IMPORTANT]
> Posiadanie **mniejszej niż wymagana** liczby udziałów nie daje **żadnej** informacji o sekrecie (information-theoretic security). Dodany padding 1024 bitów uniemożliwia ataki na małe sekrety.

### Parametry implementacji

| Parametr | Wartość |
|---|---|
| Biblioteka | secrets.js (fork grempe, via iancoleman.io/shamir) |
| Format udziałów | `8` + 2-hex x-coord + data |
| minPad | 1024 bitów |
| Kodowanie | UTF-16, 2 bajty na znak (str2hex) |
| Rekonstrukcja | JavaScript (przeglądarka); hasło nie jest zapisywane, przy `SECRET_HASH` weryfikowane na serwerze przez HTTPS |

### Dobór parametrów podziału

| Łączna liczba udziałów | Wymagane minimum | Scenariusz |
|---|---|---|
| 3 | 2 | Mała rodzina |
| 5 | 3 | Standardowy *(zalecany)* |
| 7 | 4 | Większa rodzina / firma |

---

## Architektura systemu

Użytkownik przechodzi przez kolejne warstwy weryfikacji, zanim uzyska dostęp do chronionych zasobów:

```
Użytkownik   →  wpisuje login + hasło
                         │
System PHP   →  weryfikuje hasło (bcrypt), sprawdza rate limiting i CSRF
                         │
SMS / 2FA    →  wysyła jednorazowy kod na przypisany numer telefonu
                         │
Użytkownik   →  wpisuje kod SMS
                         │
System PHP   →  weryfikuje kod, tworzy sesję, opcjonalnie zapamiętuje urządzenie
                         │
Przeglądarka →  przyjmuje udziały Shamira, odtwarza sekret lokalnie w JS
```

### Warstwy systemu

**Warstwa autoryzacji** (`/app/`)
- `login.php`: formularz logowania
- `auth.php`: logika sesji, bcrypt, 2FA, brute-force, CSRF, oraz helpery `t()` (teksty UI), `md_lite()` (markdown-lite), `empty_state_box()`
- `verify.php`: weryfikacja kodu SMS
- `resend.php`: ponowna wysyłka SMS
- `logout.php`: wylogowanie

**Warstwa dostępu** (`/app/decrypt/`)
- `index.php`: panel odszyfrowania z rekonstrukcją Shamira w JS; weryfikuje poprawność wyniku dwiema niezależnymi metodami (spójność matematyczna podzbiorów udziałów + analiza formatu tekstu), zamiast ufać samemu brakowi wyjątku
- `download.php`: bramkowane pobieranie plików (wymaga sesji, biała lista budowana z configu, log po stronie serwera) + twarda walidacja timelocka niezależna od panelu
- `log.php`: logowanie zdarzeń
- `devtools-log.php`: rejestrowanie incydentów inspekcji DevTools (z rate-limitingiem per IP)
- `timelock.php`: logika blokady czasowej po zmowie powierników (patrz [Bezpieczeństwo](#bezpieczeństwo))
- `arm-timelock.php`: uzbraja 48h blokadę po potwierdzonej rekonstrukcji hasła, wysyła alert e-mail
- `panic.php`: obsługa jednorazowego linku „Panic Button" z maila
- `reveal.php`: zwraca dane jednej osoby z listy posiadaczy dopiero po kliknięciu „odszyfruj” (od v3.2.1; sesja, token CSRF, limit żądań, wpis w logu)
- `tl-status.php`: odpytywanie stanu blokady na żywo (bez potrzeby odświeżania panelu)

**Czcionki** (`/app/fonts/`, od v3.2.0)
- `fonts.css`: deklaracje `@font-face` (Bungee, Space Mono, Syne, Barlow Condensed, Montserrat; pliki woff2 w `files/`)
- `FONTS-LICENSES.txt`: licencje czcionek (SIL OFL 1.1)
- `.htaccess`: długi cache dla plików woff2 i typ MIME `font/woff2`

**Warstwa danych** (`/private/`, poza `public_html`)
- `secret-key.php`: jeden plik configu: osoby (`$people`), pliki do pobrania (`$downloads`), instrukcja (`$instructions`), powiadomienie email (`$email_notify`), domena SMS
- `lang.php`: teksty interfejsu (jeden język, bez przełącznika, patrz [Instalacja](#instalacja))
- `rate-limit.php`: trwały rate-limiting (liczniki niezależne od sesji)
- `rate_limits.json`: liczniki prób logowania per IP/konto *(tworzy się automatycznie)*
- `trusted_devices.json`: tokeny zaufanych urządzeń *(tworzy się automatycznie)*
- `timelock.json`: stan 48h blokady po zmowie powierników *(tworzy się automatycznie, patrz [Bezpieczeństwo](#bezpieczeństwo))*
- `timelock.lock`: pusty plik pomocniczy blokady zapisu *(tworzy się automatycznie)*
- `secret-key.log`: logi zdarzeń
- `moja-baza-hasel.kdbx` *(i inne pliki do pobrania)*: serwowane wyłącznie przez `download.php`, nigdy bezpośrednio przez HTTP

> [!WARNING]
> Wszystkie wrażliwe pliki konfiguracyjne przechowywane są **poza katalogiem publicznym** serwera: błędna konfiguracja webservera nie grozi ich ujawnieniem.

---

## Bezpieczeństwo

System łączy **dziewięć niezależnych warstw ochrony**: kompromitacja jednej nie daje dostępu do systemu.

| Warstwa | Mechanizm | Szczegóły |
|---|---|---|
| 🔒 **Hasła** | bcrypt | cost=10, format `$2y$`, weryfikacja odporna na ataki czasowe |
| 🛡️ **CSRF** | Token 64 hex | Generowany kryptograficznie, weryfikowany na wszystkich endpointach zmieniających stan (logowanie, weryfikacja 2FA, ponowna wysyłka SMS, wylogowanie, log zdarzeń) |
| 🚫 **Brute-force** | Rate limiting | 3 próby/IP + 3 próby/konto w oknie 15 min; 3 błędne kody SMS/h. Liczniki trwałe po stronie serwera (plik, niezależny od sesji/cookies klienta) |
| 📱 **2FA SMS** | Kod 6-cyfrowy | Generowany kryptograficznie, ważny 10 min, cooldown 60s między wysyłkami |
| 💻 **Trusted devices** | SHA-256, HttpOnly | Secure + SameSite=Strict, plik poza `public_html`, TTL 7 dni |
| ⏱️ **Sesja** | Auto-logout | Ciasteczko sesji z jawnymi flagami HttpOnly + Secure + SameSite=Strict; limit sesji 30 min od zalogowania, odnowienie identyfikatora sesji po każdej weryfikacji |
| 🖥️ **Ochrona interfejsu** | DevTools detect | Detekcja narzędzi deweloperskich, fizyczne usunięcie DOM, rejestracja incydentu w logach z IP, REF# i czasem trwania |
| 📥 **Bramkowane pobieranie** | `download.php` + biała lista | Pliki do pobrania leżą poza `public_html`; wymagana aktywna sesja, brak bezpośredniego URL, log zawsze po stronie serwera |
| 🚨 **Ochrona przed zmową powierników** | Timelock 48h + Panic Button + weryfikacja serwerowa | Pierwsza udana rekonstrukcja hasła (opcjonalnie zweryfikowana po stronie serwera przez `SECRET_HASH`) blokuje pobieranie plików na 48h i wysyła alert e-mail z jednorazowym linkiem do natychmiastowego, trwałego zablokowania dostępu (patrz niżej) |

> [!TIP]
> **Ochrona przed zmową powierników za Twojego życia.** Algorytm Shamira matematycznie pozwala wyznaczonym osobom odtworzyć samo hasło główne, jeśli się w tym celu zmówią. To nieunikniona własność każdego systemu progowego dzielenia sekretu, nie tylko tego. System reaguje na to na trzech poziomach: (1) w przeglądarce **sprawdza spójność** złożonych udziałów (matematyczna spójność podzbiorów + analiza formatu wyniku), co odsiewa literówki i przypadkowy szum, ale samo w sobie **nie potwierdza**, że złożony sekret to prawdziwe hasło (ktoś zalogowany mógłby wkleić w pełni spójne, ale zmyślone udziały z zupełnie innym „hasłem"); (2) jeśli w configu ustawisz opcjonalny, ale mocno zalecany `SECRET_HASH` (bcrypt hash prawdziwego hasła, liczony automatycznie w dashboardzie), serwer **realnie weryfikuje** złożony sekret przez `password_verify()`, zanim cokolwiek uzbroi; (3) dopiero po tej weryfikacji **blokuje pobieranie plików na 48 godzin**, wysyłając Ci e-mail z jednorazowym linkiem „Panic Button": jedno kliknięcie trwale odcina dostęp, zanim ktokolwiek zdąży cokolwiek pobrać. Sama znajomość hasła nic nie daje bez fizycznego pliku bazy. Dla maksymalnego poziomu ochrony zalecane jest dodatkowo stosowanie klucza sprzętowego (np. YubiKey/FIDO2) jako drugiego składnika samej bazy haseł.

---

## Instalacja

### Wymagania

- PHP 8.0+
- Serwer WWW (Apache / Nginx) wspierający `.htaccess` lub odpowiednik do ochrony `/private/`
- HTTPS (TLS 1.2+): obowiązkowe, bo przesyłane są dane logowania i kody SMS
- Konto w [SMSPlanet](https://smsplanet.pl) (wysyłka kodów 2FA) z saldem na SMS-y, tokenem API i zaakceptowaną nazwą nadawcy (do czasu akceptacji możesz ustawić `SMS_SENDER` na `TEST`)
- Dostęp do katalogu poza `public_html`

---

### Krok 1: Konfiguracja (offline)

Otwórz `dashboard.html` lokalnie w przeglądarce. Zawiera trzy zakładki:

**Konfiguracja**: generuje plik `secret-key.php`:
1. Token API SMSPlanet, nazwa nadawcy SMS oraz domena do autouzupełniania kodu (Android/iOS): sama domena, bez `@` i bez `https://`
2. Próg (K) wymaganych kodów w panelu odzyskiwania (musi być zgodny z progiem ustawionym w zakładce Szyfrowanie) oraz opcjonalnie, ale zalecane: prawdziwe hasło główne (to samo co w zakładce Szyfrowanie), z którego dashboard sam liczy hasz do weryfikacji po stronie serwera (patrz [Ochrona przed zmową powierników](#bezpieczeństwo))
3. Dla każdej wyznaczonej osoby: login, hasło, imię, nazwisko, numer telefonu i czy ma być widoczna na liście posiadaczy w panelu
4. Pliki do pobrania (baza haseł, baza 2FA, instalator programu): klucz, etykieta przycisku, nazwa pliku
5. Kroki instrukcji dla panelu (formatowanie `**pogrubienie**` / `*kursywa*`)
6. Opcjonalnie: powiadomienie email o każdym logowaniu (adres odbiorcy, nadawca, `panel_url`: adres domeny panelu z subdomeną, np. `https://moja-domena.pl`; od v3.1.4 ma znaczenie dla bezpieczeństwa, więc wpisz dokładnie swoją domenę). **`panel_url` jest wymagany, gdy włączasz powiadomienia e-mail** (z niego powstaje link Panic Button w mailu). *Wskazówka: niektóre powiadomienia mogą trafiać do spamu, warto dodać adres nadawcy do białej listy na skrzynce odbiorczej*
7. Kliknij „Generuj konfigurację" i pobierz wygenerowany plik `secret-key.php`

**Szyfrowanie**: dzieli hasło główne na udziały Shamira:
1. Wpisz hasło główne do bazy haseł
2. Ustaw łączną liczbę udziałów i wymagane minimum
3. Kliknij „Generuj udziały"
4. Pobierz plik `secret-key-shares.txt`

**Generator kart**: tworzy spersonalizowane karty Secret Key gotowe do druku (format ISO ID-1, 85.6×54mm):
1. Ustawienia globalne: adres instancji (URL) oraz imię i nazwisko właściciela
2. Parametry podziału (łączna liczba udziałów i wymagane minimum), spójne z zakładkami Konfiguracja i Szyfrowanie
3. Edytowalna wiadomość na tylnej stronie karty, z żetonami do automatycznego wstawienia liczby udziałów, progu i adresu instancji
4. Dla każdej osoby: login, hasło i udział Shamira (hex): dane z dwóch poprzednich zakładek
5. Opcjonalnie: spad 2mm i linie cięcia do druku w drukarni
6. Kliknij „Generuj karty": podgląd przodu i tyłu każdej karty, gotowy do pobrania jako PDF

> [!WARNING]
> Jeśli nie korzystasz z weryfikacji po stronie serwera, usuń całą linię `define('SECRET_HASH', …)` z configu. W v3.1.0 pusta wartość (`define('SECRET_HASH', '');`) powodowała, że panel odrzucał każde hasło, nawet poprawne. Od v3.1.1 pusta wartość jest traktowana jak brak stałej, ale czytelniej jest usunąć linię. Generator w dashboardzie pomija ją, gdy pole „Prawdziwe hasło główne” jest puste.

> [!TIP]
> Wszystkie trzy narzędzia działają **offline**: dane z formularzy nie opuszczają przeglądarki (czcionki leżą lokalnie w `dashboard/fonts/`). Formularz konfiguracji generuje `secret-key.php` od zera przy każdym uruchomieniu i nie wczytuje ani nie edytuje istniejącego pliku.

---

### Krok 2: Wgranie na serwer

```bash
/home/user/
├── public_html/
│   └── app/           ← zawartość folderu /app/ (razem z podfolderami decrypt/ i fonts/)
└── private/           ← POZA public_html
    ├── secret-key.php  ← wygenerowany plik konfiguracyjny
    ├── lang.php        ← teksty interfejsu (jeden język, patrz Krok 1)
    ├── rate-limit.php  ← plik systemowy z repozytorium (rate-limiting)
    └── moja-baza-hasel.kdbx  ← Twoje pliki (serwowane przez download.php)
```

> [!NOTE]
> Od v3.2.0 czcionki są hostowane lokalnie. Wgraj na serwer **cały folder `fonts/`** (razem z podfolderem `files/`) obok `login.php`. Bez niego panel nadal działa, ale pokazuje zapasowe czcionki systemowe.

> [!WARNING]
> `lang.php` musi trafić na serwer **razem** z `secret-key.php`. `auth.php` ładuje go przez `require_once`: brak pliku wysypuje cały system (fatal error na każdej stronie), nie tylko tłumaczenia.

---

### Krok 3: Ścieżka do konfiguracji

W pliku `auth.php` (folder `app/`) ścieżka do folderu `/private/` jest zapisana w **jednym miejscu**, w stałej `PRIVATE_DIR` na początku pliku. Wszystkie pozostałe ścieżki korzystają z tej stałej, więc zmieniasz tylko tę jedną linię:

```php
// app/auth.php
define('PRIVATE_DIR', __DIR__ . '/../../../private');   // ← jedyne miejsce do zmiany

require_once PRIVATE_DIR . '/secret-key.php';
require_once PRIVATE_DIR . '/rate-limit.php';
require_once PRIVATE_DIR . '/lang.php';

// LOG_FILE i trusted_devices.json też korzystają z PRIVATE_DIR
```

Domyślnie stoi tam fragment `/../../../private`. Ścieżka jest liczona od folderu, w którym leży `auth.php`, więc dopasuj ją do swojej struktury katalogów. Przykład: `auth.php` leży w `/public_html/twoja-domena/`, a `/private/` obok `/public_html/`, więc zmieniasz `/../../../private` na `/../../private` w tej jednej linii.

---

### Krok 4: Domena w treści SMS (WebOTP)

Treść wysyłanego kodu SMS kończy się linijką `@domena #kod`: to format wymagany przez [WebOTP API](https://developer.mozilla.org/en-US/docs/Web/API/WebOTP_API), dzięki któremu przeglądarka na telefonie sama wypełnia pole kodu, bez ręcznego przepisywania z SMS-a.

Domenę ustawiasz w **Kroku 1**, w formularzu dashboardu (pole „Domena do autouzupełniania SMS"): wpisujesz samą domenę, bez `@` i bez `https://` (dashboard dokleja `@` automatycznie). Trafia do configu jako:

```php
define('SMS_AUTOFILL_DOMAIN', '@twoja-domena.pl');
```

> [!WARNING]
> Domena musi **dokładnie** zgadzać się z tą, pod którą hostujesz system, inaczej WebOTP zignoruje SMS i autouzupełnianie nie zadziała. Kod nadal dotrze i zadziała po ręcznym wpisaniu, tylko bez tej wygody.

---

### Krok 5: Dystrybucja kart

Dla każdej wyznaczonej osoby przygotuj nośnik z:
- loginem i hasłem (z zakładki Konfiguracja)
- udziałem Shamira (z pliku `secret-key-shares.txt`)
- opcjonalnie: kodem QR z tym samym udziałem
- adresem Twojej instancji systemu

---

## Struktura plików

```
secret-key/
│
├── 📁 app/                        # Publiczny: system logowania
│   ├── 📁 decrypt/                # Chroniony: panel użytkownika
│   │   ├── .htaccess
│   │   ├── arm-timelock.php
│   │   ├── card-secret-key.webp
│   │   ├── devtools-log.php
│   │   ├── download.php
│   │   ├── favicon.ico
│   │   ├── index.php
│   │   ├── key.svg
│   │   ├── log.php
│   │   ├── panic.php
│   │   ├── reveal.php
│   │   ├── timelock.php
│   │   └── tl-status.php
│   ├── 📁 fonts/                  # Czcionki hostowane lokalnie (od v3.2.0)
│   │   ├── 📁 files/              # Pliki .woff2
│   │   ├── .htaccess
│   │   ├── FONTS-LICENSES.txt
│   │   └── fonts.css
│   ├── .htaccess
│   ├── auth.php
│   ├── favicon.ico
│   ├── key.svg
│   ├── login.php
│   ├── logout.php
│   ├── resend.php
│   └── verify.php
│
├── 📁 dashboard/                  # Narzędzia konfiguracyjne (offline)
│   ├── card-back.js
│   ├── card-front.js
│   ├── dashboard.html
│   ├── favicon.ico
│   ├── 📁 fonts/                  # Czcionki dla dashboardu offline (od v3.2.0)
│   │   ├── 📁 files/              # Pliki .woff2
│   │   ├── FONTS-LICENSES.txt
│   │   └── fonts.css
│   ├── generate-card.html
│   ├── generate-hash.html
│   └── generate-shamir.html
│
├── 📁 img/                        # Zasoby graficzne
│
└── 📁 private/                    # Poza public_html: pliki konfiguracyjne
    ├── .htaccess
    ├── demo-baza-hasel.txt         # Przykładowy plik do pobrania (zastąp własnym)
    ├── lang.php                    # Teksty interfejsu (jeden język)
    ├── rate-limit.php
    └── secret-key.php
```

---

## FAQ

<details>
<summary><strong>Co się stanie jeśli zgubię kartę Secret Key?</strong></summary>

Sama karta jest bezużyteczna bez dostępu do telefonu przypisanego do danego konta: logowanie wymaga weryfikacji SMS. Ryzyko jest ograniczone, jednak właściciel powinien zostać poinformowany i rozważyć wygenerowanie nowej konfiguracji z nowym zestawem udziałów.

</details>

<details>
<summary><strong>Czy posiadając kartę mogę samodzielnie odczytać hasło?</strong></summary>

Nie. Jest to matematycznie niemożliwe. Pojedynczy udział nie ujawnia żadnej informacji o sekrecie. To właściwość algorytmu zwana information-theoretic security. Dopiero zebranie wymaganej liczby udziałów pozwala na odtworzenie hasła głównego.

</details>

<details>
<summary><strong>Co jeśli jedna z wyznaczonych osób umrze lub będzie niedostępna?</strong></summary>

System jest zaprojektowany z nadmiarowością: wystarczy zebrać minimalną wymaganą liczbę udziałów (np. 3 z 5). Niedostępność jednej lub dwóch osób nie blokuje procedury awaryjnej, o ile pozostałe mogą się zebrać.

</details>

<details>
<summary><strong>Czy hasło trafia na serwer podczas odszyfrowania?</strong></summary>

Rekonstrukcja odbywa się w przeglądarce. Jeśli w configu ustawiłeś `SECRET_HASH` (zalecane), po jej zakończeniu hasło jest przesyłane przez HTTPS do Twojego serwera tylko po to, by `password_verify()` mogło je porównać z `SECRET_HASH`. Serwer go nie zapisuje ani nie loguje. Bez `SECRET_HASH` hasło w ogóle nie opuszcza przeglądarki.

</details>

<details>
<summary><strong>Co jeśli powiernicy zmówią się i odzyskają hasło za mojego życia, bez mojej wiedzy?</strong></summary>

Samo hasło im nie wystarczy. Pliki bazy danych leżą poza katalogiem publicznym serwera, a dostęp do nich kontroluje `download.php`. W momencie pierwszej udanej rekonstrukcji hasła w panelu (opcjonalnie, ale zdecydowanie zalecane: zweryfikowanej dodatkowo po stronie serwera przez `SECRET_HASH`, żeby sama spójność złożonych udziałów (bez znajomości prawdziwego hasła) nie wystarczała do wymuszenia blokady), system automatycznie blokuje pobieranie plików na 48 godzin i wysyła Ci e-mail z alertem oraz jednorazowym linkiem „Panic Button": jedno kliknięcie trwale odcina dostęp, dając Ci czas na zmianę hasła głównego w spokoju. Jeśli dodatkowo zabezpieczasz bazę haseł kluczem sprzętowym (np. YubiKey), sama znajomość hasła nie wystarczy do jej otwarcia nawet po odblokowaniu plików.

</details>

<details>
<summary><strong>Czy mogę używać systemu z innym menedżerem haseł niż KeePassXC?</strong></summary>

Tak. Secret Key przechowuje i odtwarza **dowolne hasło główne**, niezależnie od używanego menedżera. Kompatybilny z każdym programem obsługującym hasło główne: KeePassXC, Bitwarden, 1Password i innymi.

</details>

<details>
<summary><strong>Jak wybrać próg: ile udziałów jest wymaganych?</strong></summary>

Im wyższy próg, tym większe bezpieczeństwo, ale też trudniejsze zebranie się w sytuacji kryzysowej. Rekomendowany kompromis dla standardowego użycia to **3 z 5**: pozwala na niedostępność dwóch osób przy zachowaniu dobrego poziomu ochrony.

</details>

<details>
<summary><strong>Jak długo ważne są dane logowania z karty?</strong></summary>

Bezterminowo, o ile właściciel nie wygeneruje nowej konfiguracji i nie zastąpi pliku `secret-key.php` na serwerze. Po tej operacji stare karty przestają działać i konieczne jest rozdanie nowych wszystkim wyznaczonym osobom.

</details>

<details>
<summary><strong>Czy Secret Key zastępuje testament lub postępowanie spadkowe?</strong></summary>

Nie. Secret Key nie jest narzędziem prawnym. Pieniądze z konta bankowego rodzina odzyska formalną drogą spadkową, a Secret Key uzupełnia ją tam, gdzie prawo nie pomoże: dostęp do poczty, chmury ze zdjęciami, kodów 2FA czy kryptowalut trzymanych na własnym kluczu. To nie jest porada prawna, a regulaminy niektórych usług mogą ograniczać udostępnianie haseł.

</details>

<details>
<summary><strong>Czy rodzina zobaczy całą moją prywatną korespondencję?</strong></summary>

Secret Key niczego nie odszyfrowuje i nie ma dostępu do Twojej poczty ani komunikatorów. Dzieli tylko hasło główne do Twojej bazy haseł (np. KeePass, Bitwarden), a plik bazy leży na Twoim serwerze. Bliscy po zebraniu kworum, potwierdzeniu SMS i 48-godzinnej blokadzie pobierają ten plik, a to, co w nim jest, wybierasz Ty. Możesz przygotować osobną bazę awaryjną tylko z kontami, które mają trafić do rodziny.

</details>

<details>
<summary><strong>Czy to nie jest za skomplikowane? Czy nie wystarczy zaszyfrowany pendrive i kartka z hasłem?</strong></summary>

Dla wielu osób pendrive z kartką wystarczy i jest prostszy. Secret Key jest dla tych, którzy nie chcą trzymać wszystkiego w jednym miejscu u jednej osoby: hasło jest dzielone między kilku zaufanych, a dostęp chroni SMS i 48-godzinna blokada, którą możesz anulować. Konfiguracja jest techniczna (własny serwer; dashboard offline i dokumentacja ją upraszczają), a Twoi bliscy dostają tylko karty i instrukcję.

</details>

---

<div align="center">

Jeśli ten projekt okazał się przydatny, zostaw ⭐. Dzięki temu łatwiej znajdą go inni, którzy mogą go potrzebować.

</div>

---

<div align="center">

Prawo autorskie © 2026 · [karpierz.me](https://karpierz.me)

</div>
