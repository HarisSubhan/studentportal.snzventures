# Student Portal - cPanel Deployment Guide

## Prerequisites

- cPanel hosting account with PHP 8.3+ and MySQL
- Domain: `studentportal.snzventures.com`
- SSH access (recommended) or File Manager access
- Composer installed on server (or use SSH)

---

## Step 1: Prepare Local Files

### 1.1 Update .env for Production

Edit your local `.env` file:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://studentportal.snzventures.com

# Production Database
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=your_production_db_name
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

# Student Portal Database
DB_CONNECTION_STUDENT_PORTAL=mysql
DB_HOST_STUDENT_PORTAL=localhost
DB_PORT_STUDENT_PORTAL=3306
DB_DATABASE_STUDENT_PORTAL=student_portal
DB_USERNAME_STUDENT_PORTAL=your_db_user
DB_PASSWORD_STUDENT_PORTAL=your_db_password

# Mail Configuration (update with your SMTP)
MAIL_MAILER=smtp
MAIL_HOST=smtp.your-email-provider.com
MAIL_PORT=587
MAIL_USERNAME=your-email@domain.com
MAIL_PASSWORD=your-email-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@studentportal.snzventures.com
MAIL_FROM_NAME="Student Portal"
```

### 1.2 Install Dependencies

```bash
# Install production dependencies (no dev packages)
composer install --no-dev --optimize-autoloader

# Build frontend assets
npm run build

# Clear local caches
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### 1.3 Create Deployment Package

Create a zip file of your project **excluding** these directories:
- `node_modules/`
- `vendor/` (will be installed on server)
- `storage/framework/views/`
- `storage/framework/cache/`
- `storage/logs/`
- `.git/`
- `public/build/` (optional - can be rebuilt)

**Recommended:** Use the deployment script if available:
```bash
bash verify-deployment.sh
```

---

## Step 2: Upload to cPanel

### Option A: Using File Manager (No SSH)

1. **Login to cPanel** → Go to **File Manager**

2. **Navigate to** `public_html` (or your domain's root directory)

3. **Upload the zip file** using the "Upload" button

4. **Extract the zip file** in `public_html`

5. **Move files** from the extracted folder to `public_html`:
   - Select all files in the extracted folder
   - Click "Move"
   - Set destination to `public_html`
   - Click "Move Files"

6. **Delete** the empty extracted folder and the zip file

### Option B: Using SSH (Recommended)

```bash
# Connect to your server
ssh username@your-server-ip

# Navigate to your domain directory
cd public_html

# Upload files using SCP from your local machine (run on LOCAL machine)
# Run this on your LOCAL computer, not the server:
scp -r /path/to/your/project/* username@your-server-ip:public_html/
```

---

## Step 3: Set Up Database

### 3.1 Create Database in cPanel

1. Go to **cPanel** → **MySQL® Databases**
2. Create a new database (e.g., `student_portal`)
3. Create a database user and note the username and password
4. Add the user to the database with **ALL PRIVILEGES**

### 3.2 Create Student Portal Database

1. In **cPanel** → **MySQL® Databases**
2. Create another database for student portal (e.g., `student_portal`)
3. Create user and grant all privileges

### 3.3 Import Database Schema

If you have an existing database to import:

1. Go to **cPanel** → **phpMyAdmin**
2. Select your database
3. Click **Import** tab
4. Upload your SQL file and click "Go"

---

## Step 4: Install Composer Dependencies

### Option A: Using SSH

```bash
cd public_html
composer install --no-dev --optimize-autoloader
```

### Option B: Without SSH (Using cPanel Terminal)

1. Go to **cPanel** → **Terminal**
2. Run:
```bash
cd public_html
composer install --no-dev --optimize-autoloader
```

### Option C: Manual Upload (No Composer on Server)

If your hosting doesn't have Composer:

1. On your local machine, run:
```bash
composer install --no-dev --optimize-autoloader
```

2. Upload the entire `vendor/` directory along with your project files

---

## Step 5: Configure Environment

### 5.1 Update .env on Server

Using cPanel **File Manager** or **SSH**, edit the `.env` file:

```bash
cd public_html
nano .env  # or use File Manager to edit
```

Update these critical settings:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://studentportal.snzventures.com

# Database credentials
DB_DATABASE=your_db_name
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

DB_DATABASE_STUDENT_PORTAL=student_portal
DB_USERNAME_STUDENT_PORTAL=your_db_user
DB_PASSWORD_STUDENT_PORTAL=your_db_password

# Mail settings
MAIL_MAILER=smtp
MAIL_HOST=smtp.your-provider.com
MAIL_PORT=587
MAIL_USERNAME=your-email@domain.com
MAIL_PASSWORD=your-email-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@studentportal.snzventures.com
MAIL_FROM_NAME="Student Portal"
```

### 5.2 Generate Application Key

```bash
cd public_html
php artisan key:generate
```

---

## Step 6: Set File Permissions

Using SSH or cPanel **File Manager**, set these permissions:

```bash
cd public_html

# Set storage directories to writable
chmod -R 775 storage
chmod -R 775 bootstrap/cache

# If using Linux/SSH, you may need to set ownership
# chown -R username:group storage bootstrap/cache
```

**Using File Manager:**
1. Right-click on `storage` folder → **Change Permissions**
2. Set to `755` or `775`
3. Repeat for `bootstrap/cache`

---

## Step 7: Create Symbolic Link for Storage

```bash
cd public_html
php artisan storage:link
```

This creates a symlink from `public/storage` to `storage/app/public`

---

## Step 8: Run Database Migrations

### 8.1 Run Main Application Migrations

```bash
cd public_html
php artisan migrate --force
```

### 8.2 Run Student Portal Migrations

```bash
cd public_html
php artisan migrate --path=packages/Webkul/StudentPortal/src/Database/Migrations --database=student_portal --force
```

### 8.3 Seed Database (Optional)

If you have seeders:
```bash
php artisan db:seed --force
```

---

## Step 9: Optimize Application

Run these commands to optimize for production:

```bash
cd public_html

# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize autoloader
composer dump-autoload --optimize
```

---

## Step 10: Set Up Cron Job (Optional)

If your application uses scheduled tasks:

1. Go to **cPanel** → **Cron Jobs**
2. Add a new cron job:
   - **Common Settings:** Every 5 minutes
   - **Command:**
   ```bash
   cd /home/username/public_html && php artisan schedule:run >> /dev/null 2>&1
   ```
   (Replace `/home/username/public_html` with your actual path)

---

## Step 11: Configure SSL Certificate

1. Go to **cPanel** → **SSL/TLS Status**
2. Find your domain `studentportal.snzventures.com`
3. Click **Run AutoSSL** or install SSL certificate
4. Enable **Force HTTPS** if available

---

## Step 12: Test the Application

1. Visit `https://studentportal.snzventures.com`
2. Test the following:
   - ✅ Homepage loads
   - ✅ Login page works
   - ✅ Signup page works
   - ✅ Database connection successful
   - ✅ File uploads work (if applicable)
   - ✅ Email sending works (if applicable)

---

## Step 13: Post-Deployment Verification

Create a test file to verify everything is working:

1. Create `public/test.php`:
```php
<?php
echo "PHP Version: " . phpversion() . "<br>";
echo "Laravel: " . app()->version() . "<br>";
echo "Environment: " . app()->environment() . "<br>";

try {
    \DB::connection()->getPdo();
    echo "Database: Connected<br>";
} catch (\Exception $e) {
    echo "Database Error: " . $e->getMessage() . "<br>";
}

// Check storage permissions
echo "Storage writable: " . (is_writable(storage_path()) ? 'Yes' : 'No') . "<br>";
```

2. Visit `https://studentportal.snzventures.com/test.php`
3. **Delete the file** after testing!

---

## Troubleshooting

### 500 Internal Server Error

1. Check error logs:
   - `storage/logs/laravel.log`
   - cPanel → **Errors** section

2. Verify file permissions:
   ```bash
   chmod -R 755 storage bootstrap/cache
   ```

3. Check .env file exists and is readable

### 404 Not Found

- Ensure `.htaccess` file exists in `public/` directory
- Check if mod_rewrite is enabled
- Verify `APP_URL` is correct in `.env`

### Database Connection Error

- Verify database credentials in `.env`
- Check if database user has correct permissions
- Ensure database host is `localhost` (not `127.0.0.1` on some cPanel servers)

### White Screen / Blank Page

- Enable debug temporarily: `APP_DEBUG=true` in `.env`
- Check PHP error logs in cPanel
- Verify PHP version is 8.3+

### Permission Denied Errors

```bash
chmod -R 775 storage bootstrap/cache
```

---

## Security Checklist

- [ ] Set `APP_DEBUG=false` in production
- [ ] Set `APP_ENV=production`
- [ ] Remove or protect `test.php` and other test files
- [ ] Ensure `.env` file is not publicly accessible
- [ ] SSL certificate installed and HTTPS enforced
- [ ] Regular backups scheduled
- [ ] File permissions set correctly (755 for directories, 644 for files)

---

## Maintenance

### Regular Tasks

1. **Backup database** regularly via cPanel
2. **Monitor logs** in `storage/logs/`
3. **Update dependencies** periodically:
   ```bash
   composer update --no-dev
   npm update
   ```

### Updating the Application

1. Upload new files via FTP/File Manager
2. Run:
   ```bash
   php artisan migrate --force
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   composer dump-autoload --optimize
   ```

---

## Support

For issues or questions:
- Check logs: `storage/logs/laravel.log`
- cPanel error logs
- Contact: your-support-email@domain.com

---

**Last Updated:** 2026-01-27
**Version:** 1.0