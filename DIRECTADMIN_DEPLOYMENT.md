# DirectAdmin Shared Hosting Deployment Guide
## Naath Nuer Leadership Global Assembly General Conference
**Official Domain:** `https://www.naathnuerassembly.com`  
**Application Architecture:** Laravel 12 on PHP 8.2+, MySQL 8.0+ / MariaDB 10.4+, Tailwind CSS, Alpine.js

---

## 1. Production Server Prerequisites

Verify with your DirectAdmin hosting control panel (under **PHP Version Selector** or **Server Info**):
- **PHP Version:** PHP 8.2 or 8.3
- **PHP Extensions Required:**
  - `pdo_mysql` (Database connectivity)
  - `openssl` (HTTPS, cryptography, key generation)
  - `mbstring` (Multibyte text manipulation)
  - `tokenizer` & `xml` & `ctype` (Core Laravel compiler)
  - `fileinfo` (MIME validation for document/image uploads)
  - `gd` or `imagick` (Image processing & avatars)
  - `curl` (API and outbound communications)
  - `zip` (Archive extraction and document downloads)
- **Database Engine:** MySQL 8.0+ or MariaDB 10.4+ with InnoDB support.
- **DirectAdmin Features:** SSH terminal access (recommended) or DirectAdmin File Manager + phpMyAdmin.

---

## 2. Directory Layout Architecture

DirectAdmin user accounts reside under `/home/<username>/`.

### Option A: Clean Enterprise Layout (Recommended)
Place the entire Laravel project in a private directory **outside** web access, and point `public_html` to Laravel's `public/` folder.

```
/home/<username>/
├── naathnuerassembly/            <-- Laravel application root (protected from web)
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── resources/
│   ├── routes/
│   ├── storage/
│   ├── vendor/
│   ├── .env                      <-- Secure credentials
│   └── artisan
└── domains/naathnuerassembly.com/
    └── public_html/              <-- Symlink to /home/<username>/naathnuerassembly/public
```

If DirectAdmin supports Custom Document Root (or via SSH):
```bash
cd /home/<username>/domains/naathnuerassembly.com/
rm -rf public_html
ln -s /home/<username>/naathnuerassembly/public public_html
```

### Option B: Single public_html Layout (Shared Hosting without Custom Document Root)
If symlinking is disallowed:
1. Upload the entire project into `/home/<username>/domains/naathnuerassembly.com/public_html/`.
2. Ensure the included `.htaccess` in the project root is active. It automatically forwards web requests into `public/` while strictly returning HTTP 403 Forbidden for `.env`, `vendor/`, `storage/`, and application source files.

---

## 3. Database Provisioning in DirectAdmin

1. Log into your DirectAdmin control panel.
2. Navigate to **Account Manager** &rarr; **MySQL Management**.
3. Click **Create New Database**:
   - **Database Name:** e.g., `<username>_assembly`
   - **Database Username:** e.g., `<username>_dbadmin`
   - **Password:** Generate a strong random password (save securely).
4. Ensure the database character set is `utf8mb4` with collation `utf8mb4_unicode_ci`.

---

## 4. Environment Configuration (`.env`)

1. Copy `.env.production.example` to `.env`:
   ```bash
   cp .env.production.example .env
   ```
2. Update the configuration keys:
   ```ini
   APP_NAME="Naath Nuer Leadership Global Assembly"
   APP_ENV=production
   APP_KEY=base64:...             # Generated in step 5
   APP_DEBUG=false
   APP_TIMEZONE="Africa/Addis_Ababa"
   APP_URL=https://www.naathnuerassembly.com

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=<username>_assembly
   DB_USERNAME=<username>_dbadmin
   DB_PASSWORD=<your_db_password>

   SESSION_DRIVER=file
   CACHE_STORE=file
   QUEUE_CONNECTION=sync

   # Launch protection (keep false during staging verification)
   SEO_INDEXING_ENABLED=false
   CANONICAL_DOMAIN=https://www.naathnuerassembly.com
   ```

---

## 5. File Permissions & Initial Setup Commands

Run via SSH terminal (or via DirectAdmin Scheduled Task / Web Terminal):

```bash
cd /path/to/naathnuerassembly

# 1. Set folder permissions
chmod -R 775 storage bootstrap/cache

# 2. Generate application key (if empty)
php artisan key:generate --force

# 3. Create public storage symlink for uploaded documents and images
php artisan storage:link

# 4. Run database migrations
php artisan migrate --force

# 5. Seed default institutional settings, confirmed leaders, and categories
php artisan db:seed --force

# 6. Optimize route, config, and view caches for peak production performance
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 6. Provisioning the Super Administrator

To ensure high security, **no default admin accounts with guessable passwords are hardcoded into production migrations**.

Use the custom Artisan command to create your first administrative account:
```bash
php artisan assembly:make-admin yourname@naathnuerassembly.com --name="Dr. Executive" --role=super_admin
```
The command will securely prompt you for a strong password and create the verified account.

### Available Administrative Roles
- `super_admin`: Unrestricted administrative oversight and system configuration.
- `presidents_office`: Strategic oversight, executive communiqués, and page approvals.
- `general_secretary`: Official records, resolutions, inquiries, and conferences.
- `membership_dept`: Membership reviews, approvals, member ID assignments, and member registries.
- `conference_dept`: Conference schedules, speakers, sessions, and delegate badge registries.
- `media_dept`: News communiqués, press releases, public documents, and media gallery.
- `finance_dept`: Sponsorships and conference fee records (**strictly restricted from private membership data**).

---

## 7. DirectAdmin Cron Job Configuration

Laravel requires a single cron job to handle scheduled tasks (such as database cleanups and reminder dispatches).

1. In DirectAdmin, go to **Advanced Features** &rarr; **Cron Jobs**.
2. Click **Create Cron Job**:
   - **Minute:** `*`
   - **Hour:** `*`
   - **Day of Month:** `*`
   - **Month:** `*`
   - **Day of Week:** `*`
   - **Command:**
     ```bash
     /usr/local/bin/php /home/<username>/naathnuerassembly/artisan schedule:run >> /dev/null 2>&1
     ```

---

## 8. SSL / HTTPS Setup & Canonical Domain

1. In DirectAdmin, go to **Account Manager** &rarr; **SSL Certificates**.
2. Select **Free & automatic certificate from Let's Encrypt**.
3. Choose both:
   - `naathnuerassembly.com`
   - `www.naathnuerassembly.com`
4. Save and let Let's Encrypt issue the certificate.
5. In `public/.htaccess`, automatic 301 redirection is already configured to enforce canonical HTTPS and the `www` hostname:
   `https://www.naathnuerassembly.com`

---

## 9. Staging to Live Transition

During staging and pre-launch review, the platform emits `X-Robots-Tag: noindex, nofollow, noarchive` and provides a restricted `robots.txt` to prevent premature indexing by search engines.

When the Assembly leadership officially launches the site:
1. Edit `.env`:
   ```ini
   SEO_INDEXING_ENABLED=true
   ```
2. Or log into the **Admin Portal** &rarr; **Website Settings** &rarr; toggle **Search Engine Indexing** to `Active` and click Save.
3. Clear config cache:
   ```bash
   php artisan config:cache
   ```

---

## 10. Backup and Maintenance Guidelines

### Database Backup
In DirectAdmin:
- **Option A:** DirectAdmin **Create / Restore Backups** tool.
- **Option B (Cron/SSH):**
  ```bash
  mysqldump -u <username>_dbadmin -p <username>_assembly > /home/<username>/backups/backup_$(date +%F).sql
  ```

### Storage Backup
Regularly back up `/home/<username>/naathnuerassembly/storage/app/public/` where uploaded documents, communiqués, and media items are stored.

