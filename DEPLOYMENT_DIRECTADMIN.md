# DirectAdmin Deployment & Production Handbook
## Official Institutional Portal: Naath Nuer Leadership Global Assembly General Conference
**Canonical Domain:** `https://www.naathnuerassembly.com`

---

## Table of Contents
1. [Prerequisites & Architecture](#1-prerequisites--architecture)
2. [Step 1: Create MySQL Database & User in DirectAdmin](#step-1-create-mysql-database--user-in-directadmin)
3. [Step 2: Create Official Email Inboxes in DirectAdmin](#step-2-create-official-email-inboxes-in-directadmin)
4. [Step 3: Uploading Application Files](#step-3-uploading-application-files)
5. [Step 4: Configure Production Environment (.env)](#step-4-configure-production-environment-env)
6. [Step 5: Import Database Schema & Seed Data](#step-5-import-database-schema--seed-data)
7. [Step 6: Storage Link & Folder Permissions](#step-6-storage-link--folder-permissions)
8. [Step 7: SSL Certificate (Let's Encrypt) & Canonical Verification](#step-7-ssl-certificate-lets-encrypt--canonical-verification)
9. [Administrative Login Credentials](#administrative-login-credentials)

---

## 1. Prerequisites & Architecture

* **PHP Version:** PHP 8.2 or PHP 8.3 (Enabled in DirectAdmin via *PHP Version Selector*).
* **Required PHP Extensions:** `pdo_mysql`, `openssl`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`, `curl`.
* **Database:** MySQL 5.7+ or MariaDB 10.3+.
* **Web Server:** Apache / LiteSpeed / Nginx (Apache mod_rewrite enabled).

---

## Step 1: Create MySQL Database & User in DirectAdmin

1. Log in to your **DirectAdmin Control Panel** (`https://your-server-ip:2222` or `https://server.domain.com:2222`).
2. Navigate to **Account Manager** &rarr; **MySQL Management**.
3. Click **Create New Database**.
4. Set the following fields:
   * **Database Name:** e.g., `naathnue_db` (DirectAdmin will prefix your account username, e.g., `username_naathnue_db`).
   * **Database User:** e.g., `naathnue_user` (will become `username_naathnue_user`).
   * **Database Password:** Enter a strong password (or click the random generator icon).
5. Click **Create Database**.
6. **Save these details safely**; you will enter them into `.env` in Step 4.

---

## Step 2: Create Official Email Inboxes in DirectAdmin

To ensure all inquiry dispatches and contact notifications work seamlessly:

1. In DirectAdmin, go to **E-Mail Manager** &rarr; **E-Mail Accounts**.
2. Click **Create Account** and add:
   * **Username:** `info` (Address: `info@naathnuerassembly.com`)
   * **Password:** Choose a secure password.
   * **Quota:** Set to `Unlimited` or your preferred MB limit.
3. Create the second institutional inbox:
   * **Username:** `drrebecca` (Address: `drrebecca@naathnuerassembly.com`)
   * **Password:** Choose a secure password.
4. *(Optional Email Forwarder)*: If you want incoming emails to automatically forward to Gmail:
   * Go to **E-Mail Manager** &rarr; **Forwarders** &rarr; **Create Forwarder**.
   * Forward `info@naathnuerassembly.com` &rarr; `Nyajesusnyayecu@gmail.com`.
   * Forward `drrebecca@naathnuerassembly.com` &rarr; `Nyajesusnyayecu@gmail.com`.

### SMTP Connection Settings for Laravel (.env):
* **Host:** `mail.naathnuerassembly.com` (or `localhost`)
* **Port:** `465` (with SSL) or `587` (with TLS)
* **Username:** `info@naathnuerassembly.com`
* **Password:** The password created above.

---

## Step 3: Uploading Application Files

DirectAdmin hosts domains under:
`/home/username/domains/naathnuerassembly.com/`

### Recommended Folder Layout (Secure & DirectAdmin Ready):

#### Method A: Direct Upload into `public_html` (Easiest)
1. On your computer, select all files inside `c:\dev\naack confrence project\` (including `.env`, `app`, `bootstrap`, `config`, `database`, `public`, `resources`, `routes`, `storage`, `vendor`, `.htaccess`).
2. Compress into a single **`.zip`** file (e.g. `naath_site.zip`).
3. In DirectAdmin, go to **System Info & Files** &rarr; **File Manager**.
4. Navigate to: `domains/naathnuerassembly.com/public_html/`.
5. Upload `naath_site.zip` and click **Extract**.
6. The included root `.htaccess` will automatically route all visitors to the `public/` directory safely while blocking direct access to `.env`, `storage/logs/`, and vendor files!

#### Method B: Standard Isolated Subfolder (Maximum Security)
1. Upload the zip file into `/home/username/domains/naathnuerassembly.com/laravel/` and extract it.
2. Copy the contents of `/home/username/domains/naathnuerassembly.com/laravel/public/*` into `/home/username/domains/naathnuerassembly.com/public_html/`.
3. In `/public_html/index.php`, update the paths to point to `../laravel/`:
   ```php
   require __DIR__.'/../laravel/vendor/autoload.php';
   $app = require_once __DIR__.'/../laravel/bootstrap/app.php';
   ```

---

## Step 4: Configure Production Environment (.env)

In DirectAdmin File Manager, rename `.env.production` to `.env` (or edit the existing `.env`):

```env
APP_NAME="Naath Nuer Leadership Global Assembly"
APP_ENV=production
APP_KEY=base64:sX+frheknxxamCLzx46jp+BGZ1Viplra9Vsh1gXB0Vw=
APP_DEBUG=false
APP_URL=https://www.naathnuerassembly.com

# Database Connection (from Step 1)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=username_naathnue_db
DB_USERNAME=username_naathnue_user
DB_PASSWORD=YOUR_ACTUAL_DIRECTADMIN_DB_PASSWORD

# Session & Cache
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
FILESYSTEM_DISK=public

# Mail Delivery (from Step 2)
MAIL_MAILER=smtp
MAIL_HOST=mail.naathnuerassembly.com
MAIL_PORT=465
MAIL_ENCRYPTION=ssl
MAIL_USERNAME=info@naathnuerassembly.com
MAIL_PASSWORD=YOUR_EMAIL_PASSWORD
MAIL_FROM_ADDRESS="info@naathnuerassembly.com"
MAIL_FROM_NAME="Naath Nuer Leadership Global Assembly"

# Notification Alert Recipients
ADMIN_NOTIFY_EMAIL="Nyajesusnyayecu@gmail.com,info@naathnuerassembly.com,drrebecca@naathnuerassembly.com"
```

---

## Step 5: Import Database Schema & Seed Data

You have two simple options:

### Option 1: 1-Click Import via phpMyAdmin (Recommended - No SSH required!)
1. In DirectAdmin, click **phpMyAdmin** (under *Extra Features* or *MySQL Management*).
2. Log in using your DirectAdmin database username and password.
3. Click your database name in the left sidebar (`username_naathnue_db`).
4. Click the **Import** tab at the top.
5. Click **Choose File** and select:
   `database/naathnuerassembly_mysql.sql`
6. Scroll down and click **Import** (or **Go**).
7. All 27 tables, official settings, leadership biographies, conference records, and administrator logins are immediately created and populated!

### Option 2: Via DirectAdmin Terminal / SSH
If you have SSH or Terminal enabled in DirectAdmin, simply run:
```bash
cd /home/username/domains/naathnuerassembly.com/public_html
php artisan migrate --force --seed
```

---

## Step 6: Storage Link & Folder Permissions

### 1. Storage Symlink:
Ensure uploaded documents, receipts, and photos are publicly accessible:
* **Via SSH / Terminal**:
  ```bash
  php artisan storage:link
  ```
* **Without SSH**: If you don't have SSH access, simply ensure that `public/storage` exists or create a shortcut in File Manager pointing from `public/storage` &rarr; `storage/app/public`.

### 2. File & Directory Permissions:
Ensure write permissions for runtime caches and uploads:
* `storage/` directory &rarr; `775` (or `755` depending on server setup)
* `bootstrap/cache/` directory &rarr; `775` (or `755`)

---

## Step 7: SSL Certificate (Let's Encrypt) & Canonical Verification

1. In DirectAdmin, go to **Account Manager** &rarr; **SSL Certificates**.
2. Select **Free & automatic certificate from Let's Encrypt**.
3. Check both `naathnuerassembly.com` and `www.naathnuerassembly.com`.
4. Click **Save**.
5. Once issued, your `.htaccess` will automatically enforce `https://www.naathnuerassembly.com`.

---

## Administrative Login Credentials

* **Administrative Login URL:** `https://www.naathnuerassembly.com/admin/login`
* **Super Administrator:** `admin@naathnuerassembly.com`
* **Default Setup Password:** `AdminNaath2026!`
* **President's Office Desk:** `presidency@naathnuerassembly.com`
* **General Secretariat Desk:** `secretary@naathnuerassembly.com`

*(Important: Change your password inside Admin &rarr; Users & Roles immediately after first login.)*

---

## Support & Direct Contact
* **Official Assembly Secretariat Phone / WhatsApp / Telegram:** `+251 956 364 099` (`https://t.me/+251956364099`)
* **Technical Developer:** SeyfadinA ([https://linktr.ee/seyfadinA](https://linktr.ee/seyfadinA))

