<div align="center">

<img src="../../img/secret-key-logo.svg" width="380" alt="Secret Key Logo">

</div>

---

<p align="center">
  <a href="../../README.md">🇵🇱 Polski</a> •
  <a href="README_EN.md">🇬🇧 English</a> •
  <kbd>🇪🇸 Español</kbd> •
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

### Un sistema criptográfico de acceso de emergencia a tu base de contraseñas

<br>

[![PHP](https://img.shields.io/badge/PHP-8%2B-7c3aed?style=flat-square&logo=php&logoColor=white)](https://php.net)
[![Zero SQL](https://img.shields.io/badge/Base_de_datos-Zero_SQL-4ade80?style=flat-square)](#stack)
[![Self-hosted](https://img.shields.io/badge/Alojamiento-Self--hosted-c084fc?style=flat-square)](#instalación)
[![2FA](https://img.shields.io/badge/2FA-SMS_·_SMSPlanet-38bdf8?style=flat-square)](#seguridad)
[![Shamir](https://img.shields.io/badge/Criptograf%C3%ADa-Shamir_SSS-f472b6?style=flat-square)](#algoritmo-de-shamir)
[![License](https://img.shields.io/badge/Licencia-MIT-818cf8?style=flat-square)](../../LICENSE)

<br>

**¿Qué pasa con tus cuentas después de tu muerte?**

Secret Key divide criptográficamente la contraseña maestra de tu base de contraseñas entre personas de confianza.  
Nadie la conoce por sí sola. Solo juntas, en un momento acordado, pueden reconstruirla.

<br>

![Secret Key Demo](../../img/SecretKeyGif.gif)

<br>

[**→ Ver la demo**](https://app.secretkey.website) &nbsp;·&nbsp; [**Sitio del proyecto**](https://secretkey.website) &nbsp;·&nbsp; [**Documentación**](https://secretkey.website/docs)

</div>

---

## Índice

- 01 · 🔑 [Idea](#idea)
- 02 · ⚙️ [Cómo funciona](#cómo-funciona)
- 03 · 🎬 [Presentación del sistema](#presentación-del-sistema)
- 04 · 💳 [Tarjeta Secret Key](#tarjeta-secret-key)
- 05 · 🔐 [Algoritmo de Shamir](#algoritmo-de-shamir)
- 06 · 🏗️ [Arquitectura del sistema](#arquitectura-del-sistema)
- 07 · 🛡️ [Seguridad](#seguridad)
- 08 · 🚀 [Instalación](#instalación)
- 09 · 📁 [Estructura de archivos](#estructura-de-archivos)
- 10 · ❓ [Preguntas frecuentes](#faq)

---

## Idea

Cada uno de nosotros tiene decenas de contraseñas: del correo, de la nube con fotos, de códigos 2FA, de criptomonedas. **¿Qué pasa con ellas tras nuestra muerte?** Los bancos y la herencia tienen su propia vía legal, pero el correo, la nube o las criptos guardadas con una clave propia suelen quedar cerrados para siempre.

Secret Key no almacena ni descifra nada por sí mismo: divide la contraseña maestra de tu base de contraseñas (p. ej. KeePass, Bitwarden) entre personas de confianza. El archivo de la base está en tu propio servidor y tus allegados solo pueden descargarlo tras alcanzar el quórum, confirmar por SMS y esperar el bloqueo de 48 horas. Lo que contiene la base lo decides tú. Secret Key no es una herramienta jurídica y no sustituye al testamento ni a la sucesión; los complementa donde la ley no ayuda.

Secret Key resuelve este problema creando un plan de emergencia seguro con dos garantías:

| &nbsp; | Problema | Solución |
|---|---|---|
| 🔐 | Acceso no autorizado **en vida** del propietario | Cada intento de acceso requiere una contraseña + un código SMS |
| 💀 | Allegados sin acceso a tu base de contraseñas **tras la muerte** | Las personas designadas reconstruyen la contraseña maestra con el algoritmo de Shamir y descargan el archivo de la base |

El sistema es **totalmente autoalojado**: las contraseñas, los fragmentos y los archivos nunca salen de tu servidor. Sin base de datos central ni nube; fuera de tu servidor solo usa el envío de SMS (SMSPlanet). Las fuentes se alojan localmente (desde v3.2.0), así que el navegador no se conecta a Google.

<a name="stack"></a>

```
Backend         PHP 8+, archivos planos (JSON + config PHP), cero SQL
Autorización    bcrypt cost=10, 2FA por SMS vía la API de SMSPlanet
Criptografía    Shamir Secret Sharing (secrets.js)
Frontend        HTML + JS puro, cero dependencias JS (sin conexión); fuentes alojadas localmente
```

---

## Cómo funciona

En una situación de crisis, las personas designadas realizan cuatro pasos:

```
┌──────────────────────────────────────────────────────────────────────┐
│                                                                      │
│  01  REUNIÓN         Mín. 3 de 5 personas designadas                 │
│      ─────────       Cada una tiene una tarjeta con un fragmento      │
│                                                                      │
│  02  INICIO SESIÓN   Credenciales de la tarjeta Secret Key            │
│      ──────────      + un código SMS al número de teléfono asignado  │
│                                                                      │
│  03  FRAGMENTOS      Cada persona introduce su fragmento o            │
│      ─────────       escanea el código QR de la tarjeta              │
│                                                                      │
│  04  ACCESO          Contraseña reconstruida en el navegador,         │
│      ────────        con SECRET_HASH, verificada en tu servidor       │
│                                                                      │
└──────────────────────────────────────────────────────────────────────┘
```

**Sin el teléfono asignado a la cuenta, iniciar sesión es imposible**, incluso conociendo los datos de la tarjeta.  
**Sin el número requerido de fragmentos, reconstruir la contraseña es matemáticamente imposible**, incluso con acceso al servidor.

---

## Presentación del sistema

<p align="center">
  <a href="https://www.youtube.com/watch?v=omx7mpQD5-M" target="_blank">
    <img src="../../img/video-player.webp" alt="Ver un vídeo de presentación del sistema Secret Key" width="780">
  </a>
</p>

> [!TIP]
> 🔊 El vídeo está disponible en varios idiomas: haz clic en ⚙️ en el reproductor de YouTube → **Subtítulos/Audio (pista de audio)**, para elegir el idioma del doblaje o activar los subtítulos.

---

## Tarjeta Secret Key

Cada persona designada recibe un soporte personalizado con cuatro elementos:

| Elemento | Descripción |
|---|---|
| 🔑 **Usuario y contraseña** | Credenciales de acceso únicas: cada persona tiene su propia cuenta con un número de teléfono asignado |
| 🔢 **Fragmento Shamir** | Un fragmento de clave en formato hexadecimal, uno de cinco, inútil sin los demás |
| ⊞ **Código QR** | El mismo fragmento codificado como QR: escanearlo elimina errores de transcripción manual |
| 🌐 **Dirección del sistema** | La URL de tu propia instancia de Secret Key: lleva directamente al panel de inicio de sesión |

**El formato del soporte es libre**: una hoja impresa, un PDF, una tarjeta de plástico. Lo importante es que contenga los cuatro elementos anteriores.

---

## Algoritmo de Shamir

Secret Key utiliza la biblioteca [`secrets.js`](https://github.com/grempe/secrets.js) (fork de [amper5and/secrets.js](https://github.com/amper5and/secrets.js), incluido a través de [iancoleman.io/shamir](https://iancoleman.io/shamir/)) para dividir y reconstruir el secreto.

> [!NOTE]
> La biblioteca utilizada es **idéntica a la empleada por [iancoleman.io/shamir](https://iancoleman.io/shamir/)**: el formato de los fragmentos es totalmente compatible, lo que permite una verificación independiente fuera del sistema.

### División y reconstrucción del secreto

```
Contraseña maestra: "MyKeePassPassword2024!"
         │
         ▼  División en 5 fragmentos (umbral: 3)
         │
    ┌────┴──────────────────────────────────┐
    │                                       │
    │  S1: 801a3f9c2e4b7d1...  →  Persona A │  Cada fragmento
    │  S2: 802c8f1a5e9b3d7...  →  Persona B │  es inútil sin
    │  S3: 803e2a7f4c1b9d5...  →  Persona C │  el número
    │  S4: 804b6d3e8f2a1c9...  →  Persona D │  requerido de
    │  S5: 805d9f7b2e4c3a1...  →  Persona E │  los demás
    │                                       │
    └────┬──────────────────────────────────┘
         │
         ▼  Reconstrucción: bastan 3 cualesquiera de 5
         │
    S1 + S2 + S3  →  "MyKeePassPassword2024!"  ✓
    S2 + S4 + S5  →  "MyKeePassPassword2024!"  ✓
    S1            →  ninguna información sobre el secreto  ✗
```

### Propiedades criptográficas

El secreto se codifica como el término independiente de un polinomio sobre el cuerpo GF(2⁸). Cada fragmento es un punto de ese polinomio: conociendo el número requerido de puntos, puede reconstruirse de forma única mediante interpolación de Lagrange:

```
f(x) = a₀ + a₁x + a₂x² + ... + aₖ₋₁xᵏ⁻¹  (mod p)
```

> [!IMPORTANT]
> Tener **menos del número requerido** de fragmentos no proporciona **ninguna** información sobre el secreto (information-theoretic security). El padding adicional de 1024 bits impide ataques contra secretos pequeños.

### Parámetros de implementación

| Parámetro | Valor |
|---|---|
| Biblioteca | secrets.js (fork de grempe, vía iancoleman.io/shamir) |
| Formato de fragmento | `8` + coordenada x en 2 hex + datos |
| minPad | 1024 bits |
| Codificación | UTF-16, 2 bytes por carácter (str2hex) |
| Reconstrucción | JavaScript (navegador); la contraseña no se almacena, con `SECRET_HASH`, se verifica en el servidor por HTTPS |

### Elección de los parámetros de división

| Total de fragmentos | Mínimo requerido | Escenario |
|---|---|---|
| 3 | 2 | Familia pequeña |
| 5 | 3 | Estándar *(recomendado)* |
| 7 | 4 | Familia grande / empresa |

---

## Arquitectura del sistema

El usuario pasa por sucesivas capas de verificación antes de obtener acceso a los recursos protegidos:

```
Usuario       →  introduce usuario + contraseña
                         │
Sistema PHP   →  verifica la contraseña (bcrypt), comprueba el rate limiting y el CSRF
                         │
SMS / 2FA     →  envía un código de un solo uso al número asignado
                         │
Usuario       →  introduce el código SMS
                         │
Sistema PHP   →  verifica el código, crea una sesión, opcionalmente recuerda el dispositivo
                         │
Navegador     →  recibe los fragmentos Shamir, reconstruye el secreto localmente en JS
```

### Capas del sistema

**Capa de autorización** (`/app/`)
- `login.php`: el formulario de inicio de sesión
- `auth.php`: lógica de sesión, bcrypt, 2FA, protección contra fuerza bruta, CSRF, además de las funciones auxiliares `t()` (textos de interfaz), `md_lite()` (markdown-lite), `empty_state_box()`
- `verify.php`: verificación del código SMS
- `resend.php`: reenvío del SMS
- `logout.php`: cierre de sesión

**Capa de acceso** (`/app/decrypt/`)
- `index.php`: el panel de descifrado con reconstrucción Shamir en JS; verifica el resultado con dos métodos independientes (consistencia matemática entre subconjuntos de fragmentos + análisis del formato de texto) en lugar de confiar solo en la ausencia de una excepción
- `download.php`: descargas de archivos controladas (requiere sesión, lista blanca construida a partir de la configuración, registro del lado del servidor) + validación estricta del timelock independiente del panel
- `log.php`: registro de eventos
- `devtools-log.php`: registro de intentos de inspección con DevTools (con limitación de tasa por IP)
- `timelock.php`: lógica del timelock tras la connivencia de fiduciarios (ver [Seguridad](#seguridad))
- `arm-timelock.php`: activa el bloqueo de 48h tras una reconstrucción de contraseña confirmada, envía el correo de alerta
- `panic.php`: gestiona el enlace de un solo uso «Panic Button» del correo
- `reveal.php`: devuelve los datos de un titular solo tras pulsar «descifrar» (desde v3.2.1; sesión, token CSRF, límite de solicitudes, entrada en el registro)
- `tl-status.php`: consulta en vivo del estado del bloqueo (sin necesidad de recargar el panel)

**Fuentes** (`/app/fonts/`, desde v3.2.0)
- `fonts.css`: declaraciones `@font-face` (Bungee, Space Mono, Syne, Barlow Condensed, Montserrat; archivos woff2 en `files/`)
- `FONTS-LICENSES.txt`: licencias de las fuentes (SIL OFL 1.1)
- `.htaccess`: caché larga para los archivos woff2 y tipo MIME `font/woff2`

**Capa de datos** (`/private/`, fuera de `public_html`)
- `secret-key.php`: un único archivo de configuración: personas (`$people`), archivos descargables (`$downloads`), instrucciones (`$instructions`), notificación por correo (`$email_notify`), dominio SMS
- `lang.php`: textos de interfaz (un solo idioma, sin selector, ver [Instalación](#instalación))
- `rate-limit.php`: limitación de tasa persistente (contadores independientes de la sesión)
- `rate_limits.json`: contadores de intentos de inicio de sesión por IP/cuenta *(se crea automáticamente)*
- `trusted_devices.json`: tokens de dispositivos de confianza *(se crea automáticamente)*
- `timelock.json`: estado del bloqueo de 48h tras connivencia de fiduciarios *(se crea automáticamente, ver [Seguridad](#seguridad))*
- `timelock.lock`: archivo auxiliar vacío para el bloqueo de escritura *(se crea automáticamente)*
- `secret-key.log`: registros de eventos
- `moja-baza-hasel.kdbx` *(y otros archivos descargables)*: servidos únicamente a través de `download.php`, nunca directamente por HTTP

> [!WARNING]
> Todos los archivos de configuración sensibles se almacenan **fuera del directorio público** del servidor: una configuración incorrecta del servidor web no supone riesgo de exponerlos.

---

## Seguridad

El sistema combina **nueve capas de protección independientes**: comprometer una no otorga acceso al sistema.

| Capa | Mecanismo | Detalles |
|---|---|---|
| 🔒 **Contraseñas** | bcrypt | cost=10, formato `$2y$`, verificación resistente a ataques de temporización |
| 🛡️ **CSRF** | Token de 64 hex | Generado criptográficamente, verificado en cada endpoint que cambia el estado (inicio de sesión, verificación 2FA, reenvío de SMS, cierre de sesión, registro de eventos) |
| 🚫 **Fuerza bruta** | Rate limiting | 3 intentos/IP + 3 intentos/cuenta en una ventana de 15 min; 3 códigos SMS erróneos/hora. Contadores persistentes del lado del servidor (un archivo, independiente de la sesión/cookies del cliente) |
| 📱 **2FA por SMS** | Código de 6 dígitos | Generado criptográficamente, válido durante 10 min, 60 s de espera entre envíos |
| 💻 **Dispositivos de confianza** | SHA-256, HttpOnly | Secure + SameSite=Strict, archivo fuera de `public_html`, TTL de 7 días |
| ⏱️ **Sesión** | Cierre de sesión automático | Cookie de sesión con indicadores explícitos HttpOnly + Secure + SameSite=Strict; límite fijo de 30 min desde el inicio de sesión, regeneración del ID de sesión tras cada verificación |
| 🖥️ **Protección de la interfaz** | Detección de DevTools | Detecta las herramientas de desarrollo, elimina físicamente el DOM, registra el incidente con IP, REF# y duración |
| 📥 **Descargas controladas** | `download.php` + lista blanca | Los archivos descargables están fuera de `public_html`; se requiere una sesión activa, sin URL directa, siempre registrado del lado del servidor |

> [!TIP]
| 🚨 **Protección contra connivencia de fiduciarios** | Timelock 48h + Panic Button + verificación en servidor | La primera reconstrucción exitosa de la contraseña (opcionalmente verificada en el servidor mediante `SECRET_HASH`) bloquea las descargas de archivos durante 48h y envía un correo de alerta con un enlace de un solo uso para bloquear el acceso de forma inmediata y permanente (ver más abajo) |

> **Protección contra la connivencia de los fiduciarios en vida.** El algoritmo de Shamir permite matemáticamente que las personas designadas reconstruyan la contraseña maestra si se coluden para ello. Es una propiedad inevitable de cualquier esquema de reparto de secretos por umbral, no solo de este. El sistema responde a esto en tres niveles: (1) en el navegador **comprueba la consistencia** de los fragmentos combinados (consistencia matemática entre subconjuntos + análisis del formato del resultado), esto filtra errores tipográficos y ruido aleatorio, pero por sí solo **no confirma** que el secreto combinado sea la contraseña real (alguien con sesión iniciada podría pegar fragmentos totalmente consistentes, pero inventados, con una «contraseña» completamente distinta); (2) si defines el `SECRET_HASH` opcional, pero muy recomendado, en la configuración (un hash bcrypt de la contraseña real, calculado automáticamente por el panel), el servidor **verifica de verdad** el secreto combinado mediante `password_verify()` antes de activar nada; (3) solo después de esa verificación **bloquea las descargas de archivos durante 48 horas**, enviándote un correo con un enlace de un solo uso «Panic Button»: un clic corta el acceso de forma permanente antes de que nadie pueda descargar nada. Conocer solo la contraseña no sirve de nada sin el archivo físico de la base de datos. Para máxima protección, se recomienda además usar una llave de seguridad física (p. ej. YubiKey/FIDO2) como segundo factor de la propia base de contraseñas.

---

## Instalación

### Requisitos

- PHP 8.0+
- Un servidor web (Apache / Nginx) compatible con `.htaccess` o un equivalente para proteger `/private/`
- HTTPS (TLS 1.2+): obligatorio, porque se transmiten datos de acceso y códigos SMS
- Una cuenta en [SMSPlanet](https://smsplanet.pl) (para el envío de códigos 2FA) con saldo para SMS, token de API y nombre de remitente aprobado (hasta su aprobación puedes establecer `SMS_SENDER` en `TEST`)
- Acceso a un directorio fuera de `public_html`

---

### Paso 1: Configuración (sin conexión)

Abre `dashboard.html` localmente en tu navegador. Tiene tres pestañas:

**Configuración**: genera el archivo `secret-key.php`:
1. El token de la API de SMSPlanet, el nombre del remitente del SMS y el dominio para autocompletar el código (Android/iOS): solo el dominio, sin `@` ni `https://`
2. El umbral (K) de códigos requeridos en el panel de recuperación (debe coincidir con el umbral definido en la pestaña Encriptación) y, opcionalmente pero recomendado, la contraseña maestra real (la misma usada en la pestaña Encriptación), a partir de la cual el panel calcula un hash para la verificación del lado del servidor (ver [Protección contra colusión](#seguridad))
3. Para cada persona designada: usuario, contraseña, nombre, apellido, número de teléfono y si debe ser visible en la lista de titulares en el panel
4. Archivos descargables (base de contraseñas, base 2FA, instalador del programa): clave, etiqueta del botón, nombre de archivo
5. Los pasos de instrucciones para el panel (formato: `**negrita**` / `*cursiva*`)
6. Opcional: una notificación por correo en cada inicio de sesión (dirección del destinatario, remitente, `panel_url`, la dirección del dominio del panel con subdominio, p. ej. `https://mi-dominio.es`; desde la v3.1.4 es relevante para la seguridad, así que introduce exactamente tu dominio). **`panel_url` es obligatorio al activar las notificaciones por correo** (de él se construye el enlace del Panic Button en el correo).
7. Haz clic en «Generar configuración» y descarga el archivo `secret-key.php` generado

**Encriptación**: divide la contraseña maestra en fragmentos Shamir:
1. Introduce la contraseña maestra de la base de contraseñas
2. Establece el número total de fragmentos y el mínimo requerido
3. Haz clic en «Generar fragmentos»
4. Descarga el archivo `secret-key-shares.txt`

**Generador de tarjetas**: crea tarjetas Secret Key personalizadas, listas para imprimir (formato ISO ID-1, 85.6×54mm):
1. Ajustes globales: la URL de la instancia y el nombre completo del propietario
2. Parámetros de división (número total de fragmentos y mínimo requerido), coherentes con las pestañas Configuración y Encriptación
3. Un mensaje editable en el reverso de la tarjeta, con marcadores para insertar automáticamente el número de fragmentos, el umbral y la URL de la instancia
4. Para cada persona: usuario, contraseña y fragmento Shamir (hex): datos de las dos pestañas anteriores
5. Opcional: sangrado de 2mm y líneas de corte para impresión en imprenta
6. Haz clic en «Generar tarjetas»: vista previa del anverso y reverso de cada tarjeta, lista para descargar como PDF

> [!WARNING]
> Si no usas la verificación en el servidor, elimina toda la línea `define('SECRET_HASH', …)` de la configuración. En la v3.1.0 un valor vacío (`define('SECRET_HASH', '');`) hacía que el panel rechazara cualquier contraseña, incluso la correcta. Desde la v3.1.1 un valor vacío se trata como si la constante no estuviera definida, pero la configuración queda más limpia sin la línea. El generador del dashboard la omite cuando el campo «Contraseña maestra real» está vacío.

> [!TIP]
> Las tres herramientas funcionan **sin conexión**: los datos de los formularios no salen del navegador (las fuentes están en local, en `dashboard/fonts/`). El formulario de configuración genera `secret-key.php` desde cero en cada ejecución, no carga ni edita un archivo existente.

---

### Paso 2: Subida al servidor

```bash
/home/user/
├── public_html/
│   └── app/           ← contenido de la carpeta /app/ (con las subcarpetas decrypt/ y fonts/)
└── private/           ← FUERA de public_html
    ├── secret-key.php  ← el archivo de configuración generado
    ├── lang.php        ← textos de interfaz (un idioma, ver el paso 1)
    ├── rate-limit.php  ← un archivo del sistema del repositorio (rate limiting)
    └── moja-baza-hasel.kdbx  ← tus archivos (servidos vía download.php)
```

> [!NOTE]
> Desde v3.2.0 las fuentes se alojan localmente. Sube **toda la carpeta `fonts/`** (con la subcarpeta `files/`) junto a `login.php`. Sin ella el panel sigue funcionando, pero muestra fuentes de sistema de respaldo.

> [!WARNING]
> `lang.php` debe subirse al servidor **junto con** `secret-key.php`. `auth.php` lo carga mediante `require_once`: la falta del archivo hace caer todo el sistema (error fatal en cada página), no solo las traducciones.

---

### Paso 3: Ruta a la configuración

En `auth.php` (carpeta `app/`) la ruta a la carpeta `/private/` está definida en **un solo lugar**: la constante `PRIVATE_DIR` al inicio del archivo. Todas las demás rutas usan esa constante, así que solo cambias esta línea:

```php
// app/auth.php
define('PRIVATE_DIR', __DIR__ . '/../../../private');   // ← el único lugar que hay que cambiar

require_once PRIVATE_DIR . '/secret-key.php';
require_once PRIVATE_DIR . '/rate-limit.php';
require_once PRIVATE_DIR . '/lang.php';

// LOG_FILE y trusted_devices.json también usan PRIVATE_DIR
```

Por defecto contiene el fragmento `/../../../private`. La ruta se cuenta desde la carpeta donde está `auth.php`, así que ajústala a tu estructura de directorios. Ejemplo: `auth.php` está en `/public_html/tu-dominio/` y `/private/` junto a `/public_html/`, así que cambias `/../../../private` por `/../../private` en esa única línea.

---

### Paso 4: Dominio en el contenido del SMS (WebOTP)

El contenido del código SMS enviado termina con la línea `@dominio #código`: este es el formato requerido por la [API WebOTP](https://developer.mozilla.org/en-US/docs/Web/API/WebOTP_API), gracias a la cual el navegador del teléfono rellena por sí solo el campo del código, sin necesidad de copiarlo manualmente del SMS.

El dominio se configura en el **Paso 1**, en el formulario del dashboard (campo «Dominio para autocompletar SMS»): introduces solo el dominio, sin `@` ni `https://` (el dashboard añade la `@` automáticamente). Se incorpora a la configuración así:

```php
define('SMS_AUTOFILL_DOMAIN', '@tu-dominio.es');
```

> [!WARNING]
> El dominio debe coincidir **exactamente** con aquel bajo el cual alojas el sistema, de lo contrario WebOTP ignorará el SMS y el autocompletado no funcionará. El código igualmente llegará y funcionará al introducirlo manualmente, solo sin esa comodidad.

---

### Paso 5: Distribución de las tarjetas

Para cada persona designada, prepara un soporte con:
- usuario y contraseña (desde la pestaña Configuración)
- un fragmento Shamir (desde el archivo `secret-key-shares.txt`)
- opcionalmente: un código QR con el mismo fragmento
- la dirección de tu instancia del sistema

---

## Estructura de archivos

```
secret-key/
│
├── 📁 app/                        # Público: sistema de inicio de sesión
│   ├── 📁 decrypt/                # Protegido: panel de usuario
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
│   ├── 📁 fonts/                  # Fuentes alojadas localmente (desde v3.2.0)
│   │   ├── 📁 files/              # Archivos .woff2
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
├── 📁 dashboard/                  # Herramientas de configuración (sin conexión)
│   ├── card-back.js
│   ├── card-front.js
│   ├── dashboard.html
│   ├── favicon.ico
│   ├── 📁 fonts/                  # Fuentes del dashboard sin conexión (desde v3.2.0)
│   │   ├── 📁 files/              # Archivos .woff2
│   │   ├── FONTS-LICENSES.txt
│   │   └── fonts.css
│   ├── generate-card.html
│   ├── generate-hash.html
│   └── generate-shamir.html
│
├── 📁 img/                        # Recursos gráficos
│
└── 📁 private/                    # Fuera de public_html: archivos de configuración
    ├── .htaccess
    ├── demo-baza-hasel.txt         # Archivo descargable de ejemplo (sustitúyelo por el tuyo)
    ├── lang.php                    # Textos de interfaz (un idioma)
    ├── rate-limit.php
    └── secret-key.php
```

---

## Preguntas frecuentes

<details>
<summary><strong>¿Qué pasa si pierdo mi tarjeta Secret Key?</strong></summary>

La tarjeta por sí sola es inútil sin acceso al teléfono asignado a esa cuenta: iniciar sesión requiere verificación por SMS. El riesgo es limitado, pero el propietario debería ser informado y considerar generar una nueva configuración con un nuevo conjunto de fragmentos.

</details>

<details>
<summary><strong>¿Puedo leer la contraseña yo solo con una sola tarjeta?</strong></summary>

No. Es matemáticamente imposible. Un único fragmento no revela ninguna información sobre el secreto. Es una propiedad del algoritmo llamada information-theoretic security. Solo al reunir el número requerido de fragmentos se puede reconstruir la contraseña maestra.

</details>

<details>
<summary><strong>¿Qué pasa si una de las personas designadas muere o no está disponible?</strong></summary>

El sistema está diseñado con redundancia: basta con reunir el número mínimo requerido de fragmentos (p. ej. 3 de 5). La indisponibilidad de una o dos personas no bloquea el procedimiento de emergencia, siempre que las demás puedan reunirse.

</details>

<details>
<summary><strong>¿La contraseña llega al servidor durante el descifrado?</strong></summary>

La reconstrucción ocurre en el navegador. Si configuraste `SECRET_HASH` (recomendado), la contraseña se envía después por HTTPS a tu propio servidor solo para que `password_verify()` la compare con `SECRET_HASH`. El servidor no la almacena ni la registra. Sin `SECRET_HASH`, la contraseña nunca sale del navegador.

</details>

<details>
<summary><strong>¿Qué pasa si los fiduciarios se coluden y recuperan la contraseña en vida, sin que yo lo sepa?</strong></summary>

La contraseña por sí sola no les basta. Los archivos de la base de datos están fuera del directorio público del servidor, y el acceso a ellos lo controla `download.php`. En el momento en que la contraseña se reconstruye correctamente por primera vez en el panel (opcionalmente, pero muy recomendado, verificada también en el servidor mediante `SECRET_HASH`, para que la mera consistencia de los fragmentos combinados (sin conocer la contraseña real) no baste para forzar el bloqueo), el sistema bloquea automáticamente las descargas de archivos durante 48 horas y te envía un correo de alerta con un enlace de un solo uso «Panic Button»: un clic corta el acceso de forma permanente, dándote tiempo para cambiar la contraseña maestra con calma. Si además proteges la base de contraseñas con una llave de seguridad física (p. ej. YubiKey), con solo conocer la contraseña no bastará para abrirla, incluso después de desbloquear los archivos.

</details>

<details>
<summary><strong>¿Puedo usar el sistema con un gestor de contraseñas distinto de KeePassXC?</strong></summary>

Sí. Secret Key almacena y reconstruye **cualquier contraseña maestra**, independientemente del gestor utilizado. Compatible con cualquier programa que admita una contraseña maestra: KeePassXC, Bitwarden, 1Password y otros.

</details>

<details>
<summary><strong>¿Cómo elijo el umbral: cuántos fragmentos se requieren?</strong></summary>

Cuanto mayor sea el umbral, mayor será la seguridad, pero también más difícil reunir a todos en una situación de crisis. El compromiso recomendado para un uso estándar es **3 de 5**: tolera la indisponibilidad de dos personas manteniendo un buen nivel de protección.

</details>

<details>
<summary><strong>¿Cuánto tiempo son válidas las credenciales de inicio de sesión de una tarjeta?</strong></summary>

Indefinidamente, mientras el propietario no genere una nueva configuración ni reemplace el archivo `secret-key.php` en el servidor. Tras esa operación, las tarjetas antiguas dejan de funcionar y es necesario distribuir otras nuevas a todas las personas designadas.

</details>

<details>
<summary><strong>¿Secret Key sustituye al testamento o a la sucesión?</strong></summary>

No. Secret Key no es una herramienta jurídica. El dinero de una cuenta bancaria la familia lo recupera por la vía sucesoria formal, y Secret Key la complementa donde la ley no ayuda: acceso al correo, a la nube con fotos, a códigos 2FA o a criptomonedas guardadas con una clave propia. No es asesoramiento legal, y las condiciones de algunos servicios pueden limitar el uso compartido de contraseñas.

</details>

<details>
<summary><strong>¿Mi familia verá toda mi correspondencia privada?</strong></summary>

Secret Key no descifra nada y no tiene acceso a tu correo ni a tus mensajerías. Solo divide la contraseña maestra de tu base de contraseñas (p. ej. KeePass, Bitwarden), y el archivo de la base permanece en tu servidor. Tras alcanzar el quórum, confirmar por SMS y esperar el bloqueo de 48 horas, tus allegados descargan ese archivo, y lo que contiene lo decides tú. Puedes preparar una base de emergencia aparte solo con las cuentas destinadas a la familia.

</details>

<details>
<summary><strong>¿No es demasiado complicado? ¿No basta con un pendrive cifrado y una nota con la contraseña?</strong></summary>

Para mucha gente un pendrive con una nota basta y es más sencillo. Secret Key es para quien no quiere tenerlo todo en un solo lugar con una sola persona: la contraseña se divide entre varias personas de confianza, y el acceso está protegido por SMS y un bloqueo de 48 horas que puedes cancelar. La configuración es técnica (servidor propio; el dashboard offline y la documentación la simplifican), mientras que tus allegados solo reciben tarjetas e instrucciones.

</details>

---

<div align="center">

Si este proyecto te ha resultado útil, deja una ⭐. Ayuda a que otras personas que puedan necesitarlo lo encuentren.

</div>

---

<div align="center">

Copyright © 2026 · [karpierz.me](https://karpierz.me)

</div>
