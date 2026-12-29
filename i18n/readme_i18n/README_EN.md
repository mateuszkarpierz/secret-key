<div align="center">

<img src="../../img/secret-key-logo.svg" width="380" alt="Secret Key Logo">

</div>

---

<p align="center">
  <a href="../../README.md">🇵🇱 Polski</a> •
  <kbd>🇬🇧 English</kbd> •
  <a href="README_ES.md">🇪🇸 Español</a> •
  <a href="README_DE.md">🇩🇪 Deutsch</a> •
  <a href="README_PT_BR.md">🇧🇷 Português (Brasil)</a> •
  <a href="README_FR.md">🇫🇷 Français</a> •
  <a href="README_ZH.md">🇨🇳 简体中文</a> •
  <a href="README_AR.md">🇸🇦 العربية</a> •
  <a href="README_HI.md">🇮🇳 हिन्दी</a> •
  <a href="README_JA.md">🇯🇵 日本語</a> •
  <a href="README_RU.md">🇷🇺 Русский</a> •
  <a href="README_UK.md">🇺🇦 Українська</a>
</p>

---

<div align="center">

### A cryptographic emergency-access system for your password database

<br>

[![PHP](https://img.shields.io/badge/PHP-8%2B-7c3aed?style=flat-square&logo=php&logoColor=white)](https://php.net)
[![Zero SQL](https://img.shields.io/badge/Database-Zero_SQL-4ade80?style=flat-square)](#stack)
[![Self-hosted](https://img.shields.io/badge/Hosting-Self--hosted-c084fc?style=flat-square)](#installation)
[![2FA](https://img.shields.io/badge/2FA-SMS_·_SMSPlanet-38bdf8?style=flat-square)](#security)
[![Shamir](https://img.shields.io/badge/Cryptography-Shamir_SSS-f472b6?style=flat-square)](#shamirs-algorithm)
[![License](https://img.shields.io/badge/License-MIT-818cf8?style=flat-square)](../../LICENSE)

<br>

**What happens to your accounts after you die?**

Secret Key cryptographically splits the master password to your password database among trusted people.  
No one knows it on their own. Only together, at an agreed moment, can they reconstruct it.

<br>

![Secret Key Demo](../../img/SecretKeyGif.gif)

<br>

[**→ See the demo**](https://app.secretkey.website) &nbsp;·&nbsp; [**Project website**](https://secretkey.website) &nbsp;·&nbsp; [**Documentation**](https://secretkey.website/docs)

</div>

---

## Table of contents

- 01 · 🔑 [Idea](#idea)
- 02 · ⚙️ [How it works](#how-it-works)
- 03 · 🎬 [System overview](#system-overview)
- 04 · 💳 [Secret Key card](#secret-key-card)
- 05 · 🔐 [Shamir's algorithm](#shamirs-algorithm)
- 06 · 🏗️ [System architecture](#system-architecture)
- 07 · 🛡️ [Security](#security)
- 08 · 🚀 [Installation](#installation)
- 09 · 📁 [File structure](#file-structure)
- 10 · ❓ [FAQ](#faq)

---

## Idea

Each of us has dozens of passwords: for email, photo cloud storage, 2FA codes, crypto. **What happens to them after we die?** Banks and inheritance have their own legal route, but email, cloud accounts or crypto held on your own key often stay locked forever.

Secret Key doesn't store or decrypt anything itself: it splits the master password of your password database (e.g. KeePass, Bitwarden) among trusted people. The database file stays on your own server, and your loved ones can download it only after reaching the quorum, confirming by SMS and waiting out the 48-hour lock. You decide what goes into the database. Secret Key is not a legal tool and does not replace a will or probate; it complements them where the law cannot help.

Secret Key solves this problem by creating a secure emergency plan with two guarantees:

| &nbsp; | Problem | Solution |
|---|---|---|
| 🔐 | Unauthorized access **during** the owner's lifetime | Every access attempt requires a password + an SMS code |
| 💀 | Loved ones without access to your password database **after death** | Designated people reconstruct the master password using Shamir's algorithm and download the database file |

The system is **fully self-hosted**: passwords, shares and files never leave your server. No central database and no cloud; beyond your own server it only uses SMS delivery (SMSPlanet). Fonts are hosted locally (since v3.2.0), so the browser does not connect to Google.

<a name="stack"></a>

```
Backend       PHP 8+, flat files (JSON + PHP config), zero SQL
Authorization bcrypt cost=10, 2FA SMS via SMSPlanet API
Cryptography  Shamir Secret Sharing (secrets.js)
Frontend      Plain HTML + JS, zero JS dependencies (offline); fonts hosted locally
```

---

## How it works

In a crisis situation, the designated people carry out four steps:

```
┌──────────────────────────────────────────────────────────────────────┐
│                                                                      │
│  01  GATHER          Min. 3 of 5 designated people                   │
│      ─────────       Each has a card with a key fragment             │
│                                                                      │
│  02  LOG IN          Login credentials from the Secret Key card      │
│      ──────────      + an SMS code to the assigned phone number      │
│                                                                      │
│  03  SHARES          Each person enters their fragment or            │
│      ─────────       scans the QR code from the card                 │
│                                                                      │
│  04  ACCESS          Password reconstructed locally in the browser,  │
│      ────────        with SECRET_HASH, verified on your server       │
│                                                                      │
└──────────────────────────────────────────────────────────────────────┘
```

**Without the phone assigned to an account, logging in is impossible**, even knowing the data from the card.  
**Without the required number of shares, reconstructing the password is mathematically impossible**, even with access to the server.

---

## System overview

<p align="center">
  <a href="https://www.youtube.com/watch?v=omx7mpQD5-M" target="_blank">
    <img src="../../img/video-player.webp" alt="Watch a video presenting the Secret Key system" width="780">
  </a>
</p>

> [!TIP]
> 🔊 This video is available in multiple languages: click the ⚙️ icon in the YouTube player → **Subtitles/Audio (Audio track)**, to pick the dubbing language or turn on captions.

---

## Secret Key card

Each designated person receives a personalized carrier with four elements:

| Element | Description |
|---|---|
| 🔑 **Login and password** | Unique access credentials: each person has their own account with an assigned phone number |
| 🔢 **Shamir share** | A key fragment in hex format, one of five, useless without the rest |
| ⊞ **QR code** | The same share encoded as a QR code: scanning eliminates manual-transcription errors |
| 🌐 **System address** | The URL of your own Secret Key instance: leads straight to the login panel |

**The carrier format is up to you**: a printed sheet, a PDF, a plastic card. What matters is that it contains the four elements above.

---

## Shamir's algorithm

Secret Key uses the [`secrets.js`](https://github.com/grempe/secrets.js) library (fork of [amper5and/secrets.js](https://github.com/amper5and/secrets.js), vendored via [iancoleman.io/shamir](https://iancoleman.io/shamir/)) to split and reconstruct the secret.

> [!NOTE]
> The library used is **identical to the one used by [iancoleman.io/shamir](https://iancoleman.io/shamir/)**: the share format is fully compatible, which allows independent verification outside the system.

### Splitting and reconstructing the secret

```
Master password: "MyKeePassPassword2024!"
         │
         ▼  Split into 5 shares (threshold: 3)
         │
    ┌────┴──────────────────────────────────┐
    │                                       │
    │  S1: 801a3f9c2e4b7d1...  →  Person A  │  Each share
    │  S2: 802c8f1a5e9b3d7...  →  Person B  │  is useless
    │  S3: 803e2a7f4c1b9d5...  →  Person C  │  without the
    │  S4: 804b6d3e8f2a1c9...  →  Person D  │  required rest
    │  S5: 805d9f7b2e4c3a1...  →  Person E  │
    │                                       │
    └────┬──────────────────────────────────┘
         │
         ▼  Reconstruction: any 3 of 5 are enough
         │
    S1 + S2 + S3  →  "MyKeePassPassword2024!"  ✓
    S2 + S4 + S5  →  "MyKeePassPassword2024!"  ✓
    S1            →  no information about the secret  ✗
```

### Cryptographic properties

The secret is encoded as the free term of a polynomial over the field GF(2⁸). Each share is a point on that polynomial: knowing the required number of points, it can be uniquely reconstructed via Lagrange interpolation:

```
f(x) = a₀ + a₁x + a₂x² + ... + aₖ₋₁xᵏ⁻¹  (mod p)
```

> [!IMPORTANT]
> Holding **fewer than the required** number of shares gives **zero** information about the secret (information-theoretic security). The added 1024-bit padding prevents attacks on small secrets.

### Implementation parameters

| Parameter | Value |
|---|---|
| Library | secrets.js (grempe fork, via iancoleman.io/shamir) |
| Share format | `8` + 2-hex x-coord + data |
| minPad | 1024 bits |
| Encoding | UTF-16, 2 bytes per character (str2hex) |
| Reconstruction | JavaScript (browser); the password is not stored, with `SECRET_HASH`, verified on the server over HTTPS |

### Choosing the split parameters

| Total shares | Required minimum | Scenario |
|---|---|---|
| 3 | 2 | Small family |
| 5 | 3 | Standard *(recommended)* |
| 7 | 4 | Larger family / company |

---

## System architecture

The user passes through successive verification layers before gaining access to protected resources:

```
User         →  enters login + password
                         │
PHP system   →  verifies the password (bcrypt), checks rate limiting and CSRF
                         │
SMS / 2FA    →  sends a one-time code to the assigned phone number
                         │
User         →  enters the SMS code
                         │
PHP system   →  verifies the code, creates a session, optionally remembers the device
                         │
Browser      →  accepts the Shamir shares, reconstructs the secret locally in JS
```

### System layers

**Authorization layer** (`/app/`)
- `login.php`: the login form
- `auth.php`: session logic, bcrypt, 2FA, brute-force, CSRF, plus the helpers `t()` (UI texts), `md_lite()` (markdown-lite), `empty_state_box()`
- `verify.php`: SMS code verification
- `resend.php`: SMS resend
- `logout.php`: logout

**Access layer** (`/app/decrypt/`)
- `index.php`: the decryption panel with Shamir reconstruction in JS; verifies the result with two independent methods (mathematical consistency across share subsets + text-format analysis) instead of trusting the mere absence of an exception
- `download.php`: gated file downloads (requires a session, a whitelist built from the config, server-side logging) + hard timelock validation independent of the panel
- `log.php`: event logging
- `devtools-log.php`: logging DevTools-inspection incidents (with per-IP rate limiting)
- `timelock.php`: timelock logic after trustee collusion (see [Security](#security))
- `arm-timelock.php`: arms the 48h lock after a confirmed password reconstruction, sends the alert email
- `panic.php`: handles the one-time "Panic Button" link from the email
- `reveal.php`: returns the details of one holder only after "decrypt" is clicked (since v3.2.1; session, CSRF token, request limit, log entry)
- `tl-status.php`: live polling of the lock state (no need to refresh the panel)

**Fonts** (`/app/fonts/`, since v3.2.0)
- `fonts.css`: `@font-face` declarations (Bungee, Space Mono, Syne, Barlow Condensed, Montserrat; woff2 files in `files/`)
- `FONTS-LICENSES.txt`: font licenses (SIL OFL 1.1)
- `.htaccess`: long cache for woff2 files and the `font/woff2` MIME type

**Data layer** (`/private/`, outside `public_html`)
- `secret-key.php`: a single config file: people (`$people`), downloadable files (`$downloads`), instructions (`$instructions`), email notification (`$email_notify`), SMS domain
- `lang.php`: interface texts (a single language, no switcher, see [Installation](#installation))
- `rate-limit.php`: persistent rate limiting (counters independent of the session)
- `rate_limits.json`: login-attempt counters per IP/account *(created automatically)*
- `trusted_devices.json`: trusted-device tokens *(created automatically)*
- `timelock.json`: 48h lock state after trustee collusion *(created automatically, see [Security](#security))*
- `timelock.lock`: empty helper file for write locking *(created automatically)*
- `secret-key.log`: event logs
- `moja-baza-hasel.kdbx` *(and other downloadable files)*: served only through `download.php`, never directly over HTTP

> [!WARNING]
> All sensitive configuration files are stored **outside the public directory** of the server: a misconfigured web server does not risk exposing them.

---

## Security

The system combines **nine independent layers of protection**: compromising one does not grant access to the system.

| Layer | Mechanism | Details |
|---|---|---|
| 🔒 **Passwords** | bcrypt | cost=10, `$2y$` format, timing-attack-resistant verification |
| 🛡️ **CSRF** | 64-hex token | Cryptographically generated, verified on every state-changing endpoint (login, 2FA verification, SMS resend, logout, event log) |
| 🚫 **Brute-force** | Rate limiting | 3 attempts/IP + 3 attempts/account in a 15-min window; 3 wrong SMS codes/hour. Persistent server-side counters (a file, independent of the client's session/cookies) |
| 📱 **SMS 2FA** | 6-digit code | Cryptographically generated, valid for 10 min, 60s cooldown between sends |
| 💻 **Trusted devices** | SHA-256, HttpOnly | Secure + SameSite=Strict, file outside `public_html`, 7-day TTL |
| ⏱️ **Session** | Auto-logout | Session cookie with explicit HttpOnly + Secure + SameSite=Strict flags; hard 30-min limit from login, session ID regenerated after every verification |
| 🖥️ **Interface protection** | DevTools detection | Detects developer tools, physically removes the DOM, logs the incident with IP, REF#, and duration |
| 📥 **Gated downloads** | `download.php` + whitelist | Downloadable files live outside `public_html`; an active session is required, no direct URL, always logged server-side |

> [!TIP]
| 🚨 **Trustee-collusion protection** | 48h timelock + Panic Button + server-side verification | The first successful password reconstruction (optionally verified server-side via `SECRET_HASH`) blocks file downloads for 48h and sends an alert email with a one-time link to immediately and permanently block access (see below) |

> **Protection against trustee collusion during your lifetime.** Shamir's algorithm mathematically allows designated trustees to reconstruct the master password itself if they collude to do so. This is an unavoidable property of any threshold secret-sharing scheme, not just this one. The system responds to this on three levels: (1) in the browser it **checks consistency** of the combined shares (mathematical consistency across share subsets + result-format analysis), this filters out typos and random noise, but on its own it **does not confirm** the combined secret is the real password (a logged-in person could paste fully consistent, but made-up, shares with a completely different "password"); (2) if you set the optional, but strongly recommended, `SECRET_HASH` in the config (a bcrypt hash of the real password, computed automatically by the dashboard), the server **genuinely verifies** the combined secret via `password_verify()` before arming anything; (3) only after that verification does it **block file downloads for 48 hours**, sending you an email with a one-time "Panic Button" link: one click permanently cuts off access before anyone can download anything. Knowing the password alone is worthless without the physical database file. For maximum protection, it's additionally recommended to use a hardware key (e.g. YubiKey/FIDO2) as a second factor for the password database itself.

---

## Installation

### Requirements

- PHP 8.0+
- A web server (Apache / Nginx) that supports `.htaccess` or an equivalent to protect `/private/`
- HTTPS (TLS 1.2+): mandatory, because login data and SMS codes are transmitted
- An account with [SMSPlanet](https://smsplanet.pl) (for sending 2FA codes) with SMS credit, an API token and an approved sender name (until it is approved, you can set `SMS_SENDER` to `TEST`)
- Access to a directory outside `public_html`

---

### Step 1: Configuration (offline)

Open `dashboard.html` locally in your browser. It has three tabs:

**Configuration**: generates the `secret-key.php` file:
1. The SMSPlanet API token, the SMS sender name, and the domain for autofilling the code (Android/iOS): just the domain, without `@` and without `https://`
2. The threshold (K) of required codes for the recovery panel (must match the threshold set in the Encryption tab) and, optionally but recommended, the real master password (the same one used in the Encryption tab), from which the dashboard computes a hash for server-side verification (see [Collusion risk protection](#security))
3. For each designated person: login, password, first name, last name, phone number, and whether they should be visible on the holder list in the panel
4. Downloadable files (password database, 2FA database, program installer): key, button label, filename
5. The instruction steps for the panel (formatting: `**bold**` / `*italic*`)
6. Optional: an email notification for every login (recipient address, sender, `panel_url`, the panel's domain address with subdomain, e.g. `https://my-domain.com`; since v3.1.4 it matters for security, so enter exactly your own domain). **`panel_url` is required when you enable e-mail notifications** (the Panic Button link in the email is built from it).
7. Click "Generate configuration" and download the generated `secret-key.php` file

**Encryption**: splits the master password into Shamir shares:
1. Enter the master password to the password database
2. Set the total number of shares and the required minimum
3. Click "Generate shares"
4. Download the `secret-key-shares.txt` file

**Card Generator**: creates personalized Secret Key cards ready to print (ISO ID-1 format, 85.6×54mm):
1. Global settings: the instance URL and the owner's full name
2. Split parameters (total shares and required minimum), consistent with the Configuration and Encryption tabs
3. An editable message on the back of the card, with tokens to auto-insert the share count, the threshold, and the instance URL
4. For each person: login, password, and Shamir share (hex): data from the two previous tabs
5. Optional: 2mm bleed and cut lines for print-shop printing
6. Click "Generate cards": preview of the front and back of each card, ready to download as a PDF

> [!WARNING]
> If you don't use server-side verification, remove the whole `define('SECRET_HASH', …)` line from the config. In v3.1.0 an empty value (`define('SECRET_HASH', '');`) made the panel reject every password, even the correct one. As of v3.1.1 an empty value is treated as if the constant were not set, but the config is cleaner without the line. The dashboard generator omits it when the “Real master password” field is empty.

> [!TIP]
> All three tools work **offline**: form data does not leave the browser (the fonts sit locally in `dashboard/fonts/`). The configuration form generates `secret-key.php` from scratch on every run, it doesn't load or edit an existing file.

---

### Step 2: Uploading to the server

```bash
/home/user/
├── public_html/
│   └── app/           ← contents of the /app/ folder (including the decrypt/ and fonts/ subfolders)
└── private/           ← OUTSIDE public_html
    ├── secret-key.php  ← the generated configuration file
    ├── lang.php        ← interface texts (a single language, see Step 1)
    ├── rate-limit.php  ← a system file from the repository (rate limiting)
    └── moja-baza-hasel.kdbx  ← your files (served via download.php)
```

> [!NOTE]
> Since v3.2.0 the fonts are hosted locally. Upload the **whole `fonts/` folder** (with the `files/` subfolder) next to `login.php`. Without it the panel still works, but shows fallback system fonts.

> [!WARNING]
> `lang.php` must be uploaded to the server **together with** `secret-key.php`. `auth.php` loads it via `require_once`: a missing file crashes the whole system (a fatal error on every page), not just the translations.

---

### Step 3: Path to the configuration

In `auth.php` (the `app/` folder) the path to the `/private/` folder is set in **one place**, the `PRIVATE_DIR` constant at the top of the file. All other paths use that constant, so you change just this one line:

```php
// app/auth.php
define('PRIVATE_DIR', __DIR__ . '/../../../private');   // ← the only place to change

require_once PRIVATE_DIR . '/secret-key.php';
require_once PRIVATE_DIR . '/rate-limit.php';
require_once PRIVATE_DIR . '/lang.php';

// LOG_FILE and trusted_devices.json also use PRIVATE_DIR
```

By default it contains the fragment `/../../../private`. The path is counted from the folder where `auth.php` is located, so adjust it to your directory layout. Example: `auth.php` is in `/public_html/your-domain/` and `/private/` is next to `/public_html/`, so change `/../../../private` to `/../../private` in that one line.

---

### Step 4: Domain in the SMS content (WebOTP)

The content of the sent SMS code ends with the line `@domain #code`: this is the format required by the [WebOTP API](https://developer.mozilla.org/en-US/docs/Web/API/WebOTP_API), thanks to which the browser on the phone fills in the code field on its own, without manually retyping it from the SMS.

You set the domain in **Step 1**, in the dashboard form (the "SMS autofill domain" field): you enter just the domain, without `@` and without `https://` (the dashboard adds the `@` automatically). It goes into the config as:

```php
define('SMS_AUTOFILL_DOMAIN', '@your-domain.com');
```

> [!WARNING]
> The domain must **exactly** match the one you host the system under, otherwise WebOTP will ignore the SMS and autofill won't work. The code will still arrive and work when entered manually, just without that convenience.

---

### Step 5: Distributing the cards

For each designated person, prepare a carrier with:
- a login and password (from the Configuration tab)
- a Shamir share (from the `secret-key-shares.txt` file)
- optionally: a QR code with the same share
- the address of your system instance

---

## File structure

```
secret-key/
│
├── 📁 app/                        # Public: login system
│   ├── 📁 decrypt/                # Protected: user panel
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
│   ├── 📁 fonts/                  # Locally hosted fonts (since v3.2.0)
│   │   ├── 📁 files/              # .woff2 files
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
├── 📁 dashboard/                  # Configuration tools (offline)
│   ├── card-back.js
│   ├── card-front.js
│   ├── dashboard.html
│   ├── favicon.ico
│   ├── 📁 fonts/                  # Fonts for the offline dashboard (since v3.2.0)
│   │   ├── 📁 files/              # .woff2 files
│   │   ├── FONTS-LICENSES.txt
│   │   └── fonts.css
│   ├── generate-card.html
│   ├── generate-hash.html
│   └── generate-shamir.html
│
├── 📁 img/                        # Graphic assets
│
└── 📁 private/                    # Outside public_html: configuration files
    ├── .htaccess
    ├── demo-baza-hasel.txt         # Example downloadable file (replace with your own)
    ├── lang.php                    # Interface texts (a single language)
    ├── rate-limit.php
    └── secret-key.php
```

---

## FAQ

<details>
<summary><strong>What happens if I lose my Secret Key card?</strong></summary>

The card by itself is useless without access to the phone assigned to that account: logging in requires SMS verification. The risk is limited, but the owner should be informed and consider generating a new configuration with a new set of shares.

</details>

<details>
<summary><strong>Can I read the password on my own with just one card?</strong></summary>

No. It's mathematically impossible. A single share reveals no information about the secret. This is a property of the algorithm called information-theoretic security. Only gathering the required number of shares allows the master password to be reconstructed.

</details>

<details>
<summary><strong>What if one of the designated people dies or becomes unavailable?</strong></summary>

The system is designed with redundancy: it's enough to gather the minimum required number of shares (e.g. 3 of 5). One or two people being unavailable doesn't block the emergency procedure, as long as the rest can get together.

</details>

<details>
<summary><strong>Does the password reach the server during decryption?</strong></summary>

Reconstruction happens in the browser. If you set `SECRET_HASH` in the config (recommended), the password is then sent over HTTPS to your own server only so that `password_verify()` can compare it with `SECRET_HASH`. The server does not store or log it. Without `SECRET_HASH` the password never leaves the browser.

</details>

<details>
<summary><strong>What if the trustees collude and recover the password during my lifetime, without my knowledge?</strong></summary>

The password alone isn't enough for them. The database files live outside the server's public directory, and access to them is controlled by `download.php`. The moment the password is first successfully reconstructed in the panel (optionally, but strongly recommended, also verified server-side via `SECRET_HASH`, so that mere consistency of the combined shares (without knowing the real password) isn't enough to force the lock), the system automatically blocks file downloads for 48 hours and sends you an alert email with a one-time "Panic Button" link: one click permanently cuts off access, giving you time to change the master password in peace. If you additionally protect the password database with a hardware key (e.g. YubiKey), knowing the password alone isn't enough to open it even after the files are unlocked.

</details>

<details>
<summary><strong>Can I use the system with a password manager other than KeePassXC?</strong></summary>

Yes. Secret Key stores and reconstructs **any master password**, regardless of the manager used. Compatible with any program that supports a master password: KeePassXC, Bitwarden, 1Password, and others.

</details>

<details>
<summary><strong>How do I choose the threshold: how many shares are required?</strong></summary>

The higher the threshold, the greater the security, but also the harder it is to gather everyone in a crisis situation. The recommended compromise for standard use is **3 of 5**: it tolerates two people being unavailable while keeping a good level of protection.

</details>

<details>
<summary><strong>How long are the login credentials from a card valid?</strong></summary>

Indefinitely, as long as the owner doesn't generate a new configuration and replace the `secret-key.php` file on the server. After that operation, the old cards stop working, and new ones need to be distributed to all the designated people.

</details>

<details>
<summary><strong>Does Secret Key replace a will or the inheritance process?</strong></summary>

No. Secret Key is not a legal tool. Money in a bank account is recovered by the family through the formal inheritance process, and Secret Key complements it where the law cannot help: access to email, cloud photos, 2FA codes or cryptocurrency held on your own key. This is not legal advice, and the terms of some services may restrict sharing passwords.

</details>

<details>
<summary><strong>Will my family see all my private correspondence?</strong></summary>

Secret Key does not decrypt anything and has no access to your email or messengers. It only splits the master password of your password database (e.g. KeePass, Bitwarden), and the database file stays on your own server. After reaching the quorum, confirming by SMS and waiting out the 48-hour lock, your loved ones download that file, and what is in it is up to you. You can prepare a separate emergency database containing only the accounts meant for your family.

</details>

<details>
<summary><strong>Isn't this too complicated? Wouldn't an encrypted USB stick and a note with the password be enough?</strong></summary>

For many people a USB stick with a note is enough and simpler. Secret Key is for those who do not want to keep everything in one place with one person: the password is split among several trusted people, and access is protected by SMS and a 48-hour lock you can cancel. Setup is technical (your own server; the offline dashboard and documentation simplify it), while your loved ones only get cards and instructions.

</details>

---

<div align="center">

If this project has been useful to you, leave a ⭐. It helps others who might need it find it.

</div>

---

<div align="center">

Copyright © 2026 · [karpierz.me](https://karpierz.me)

</div>
