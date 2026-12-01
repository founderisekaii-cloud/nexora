# cPanel Deployment Guide — Nexora Technologies

## 1. Hosting Prerequisites
- PHP **8.2 or 8.3+** with extensions: `pdo`, `pdo_mysql`, `openssl`, `mbstring`, `fileinfo`, `json` (recommended: `sodium`, `gd`, `zip`).
- MySQL **8.0+** or MariaDB **10.6+**.
- Apache with `mod_rewrite`, `mod_headers`, `mod_deflate`, `mod_expires` enabled (standard on cPanel).
- SSL certificate active (cPanel **AutoSSL** / Let's Encrypt).

## 2. Recommended Directory Structure (Secrets Outside `public_html`)
Upload and extract `dist/nexora-cpanel-deploy.zip` into `/home/<cpanel_user>/nexora/`:

```text
/home/<cpanel_user>/
├── nexora/
│   ├── app/
│   ├── config/
│   ├── database/
│   ├── storage/
│   ├── .env                <-- Generated outside public_html
│   └── public_html/        <-- Point primary domain Document Root here, OR move its contents into /home/<cpanel_user>/public_html/
```

If your primary domain is locked to `/home/<cpanel_user>/public_html/`:
1. Place `app/`, `config/`, `database/`, `storage/`, `composer.json`, and `.env` in `/home/<cpanel_user>/`.
2. Copy the contents of `nexora-cpanel/public_html/` into `/home/<cpanel_user>/public_html/`.
3. Verify `public_html/index.php` resolves `dirname(__DIR__) . '/config/bootstrap.php'`.

### Subfolder Fallback (If Host Restricts Access Above `public_html`)
`public_html/index.php` also checks `__DIR__ . '/protected/config/bootstrap.php'`. If your host forces all files inside `public_html/`, move `app/`, `config/`, `database/`, `storage/`, and `.env` into `public_html/protected/`. The root `.htaccess` explicitly blocks all HTTP requests to `^protected(/|$)` and dotfiles (`^\.`), and `storage/.htaccess` sets `Require all denied`.

## 3. MySQL Database Setup in cPanel
1. Open **cPanel -> MySQL Databases**.
2. Create a database (e.g., `cpaneluser_nexora`).
3. Create a database user with a strong password and grant **ALL PRIVILEGES** on `cpaneluser_nexora`.

## 4. Installation & Initial Super Admin Setup
### Option A: Using cPanel Terminal / SSH (Recommended)
```bash
cd /home/<cpanel_user>/nexora
php database/install.php \
  --db-host=127.0.0.1 \
  --db-port=3306 \
  --db-name=cpaneluser_nexora \
  --db-user=cpaneluser_dbuser \
  --db-pass='YOUR_DB_PASSWORD' \
  --app-url=https://www.yourdomain.com \
  --admin-name="Super Admin" \
  --admin-email=admin@yourdomain.com \
  --admin-pass="StrongAdminPassword!2026"
```
This script generates a unique 32-byte `APP_ENCRYPTION_KEY`, writes `.env` outside `public_html`, executes `database/schema.sql` and `database/seed.sql`, creates your Super Admin account (hashed via Argon2id/bcrypt), and writes `storage/.installed.lock`.

### Option B: Manual phpMyAdmin + `.env` Setup (If Terminal/SSH is Disabled)
1. Open **cPanel -> phpMyAdmin**, select your database, and import `database/schema.sql`, then `database/seed.sql`.
2. Copy `config/.env.example` to `.env` outside `public_html`.
3. Generate a 32-byte key (`php -r "echo 'base64:' . base64_encode(random_bytes(32));"` or 64 random hex chars) for `APP_ENCRYPTION_KEY`.
4. Fill in `APP_URL`, `DB_*`, and `MAIL_*` values in `.env`.
5. Insert the initial Super Admin row into `users` (using PHP `password_hash($pw, PASSWORD_ARGON2ID)`) and link it in `user_roles` to `roles.slug = 'super_admin'`.

## 5. Composer Dependencies (Optional)
The application includes a built-in PSR-4 autoloader and an RFC-compliant SMTP client (`app/Core/Mailer.php`) so it runs out of the box without requiring `vendor/`. If you wish to install dev tools or optional packages on a server with Composer:
```bash
composer install --no-dev --optimize-autoloader
```

## 6. SSL & `.htaccess` Configuration
1. Enable **AutoSSL** in cPanel for both `yourdomain.com` and `www.yourdomain.com`.
2. `public_html/.htaccess` automatically redirects HTTP to HTTPS (`RewriteCond %{HTTPS} !=on`) for all non-localhost hosts, enforces security headers, enables Gzip compression (`mod_deflate`), configures browser caching (`mod_expires`), and disables PHP execution inside `public_html/uploads/`.

## 7. SMTP & Email Configuration
1. Create departmental mailboxes in **cPanel -> Email Accounts** (`info@`, `sales@`, `hr@`, `careers@`, `training@`, `support@`).
2. Sign into `/admin/login` as Super Admin -> **Email & SMTP**.
3. Enter your cPanel SMTP host (e.g., `mail.yourdomain.com`), port (`587` with `STARTTLS` or `465` with `SSL`), username, and password (stored AEAD-encrypted at rest).
4. Click **Save & Send Test Email** and inspect **Admin -> Email Logs**.

## 8. Automated Cron Backups (Recommended)
In **cPanel -> Cron Jobs**, add a daily backup job (e.g., `0 2 * * *`):
```bash
/usr/local/bin/php -r "require '/home/<cpanel_user>/nexora/config/bootstrap.php'; Nexora\Services\BackupService::createSqlBackup();"
```
Note: Backups are saved outside `public_html` in `storage/backups/`. Download copies off-server regularly via SFTP or cPanel Backup Wizard.

## 9. Production Launch Checklist
- [ ] `APP_ENV=production` and `APP_DEBUG=false` in `.env`
- [ ] `APP_ENCRYPTION_KEY` set to a unique 32-byte key
- [ ] HTTPS active with valid SSL certificate
- [ ] Real company CIN, registered office address, phone, WhatsApp number, and departmental emails updated in **Admin -> Website Settings**
- [ ] Placeholder portfolio blueprints replaced/augmented with authorized client case studies
- [ ] Google Search Console verification code & consent-gated GA4 ID configured if desired
- [ ] Test one form submission on `/contact-us` and verify MySQL persistence + email receipt

## 10. Rollback Procedure
1. Put a temporary maintenance page or restore the previous `public_html/` + `app/` release archive from your pre-deploy backup.
2. Restore the MySQL snapshot taken before deployment (`mysql -u USER -p DB_NAME < predeploy_backup.sql` or via phpMyAdmin Import).
3. Clear browser/CDN caches and verify `/api/health` returns `{"ok":true}`.
