# ISP Billing Pro - Deployment Guide for Shared Hosting (ExonHost / cPanel)

## Quick Deploy (3 Steps)

### 1. Upload Files
Upload all project files to your hosting (via FTP or cPanel File Manager).
Upload to the root (e.g., `/home/youruser/` or `public_html/`)

### 2. Configure Environment
Copy `.env.production` to `.env`:
```
cp .env.production .env
```

Edit `.env` with your actual credentials:
```env
APP_URL=https://yourdomain.com
DB_DATABASE=ispbiling
DB_USERNAME=cpanel_user
DB_PASSWORD=cpanel_password
```

### 3. Run Deployment Script
Via SSH or cPanel Terminal:
```bash
cd /home/youruser/
chmod +x deploy.sh
./deploy.sh
```

Or via cPanel Cron Job (run once):
```bash
cd /home/youruser/ && php artisan migrate --force && php artisan storage:link && php artisan optimize
```

---

## Important Notes

### Domain Setup
- Point your domain to the `/public` folder. In cPanel, set the document root to `/home/youruser/public`
- If the domain already has a `public_html` folder, upload the project in the parent directory and symlink:
```
ln -s /home/youruser/isp-billing/public /home/youruser/public_html
```

### Assets
- Assets are pre-built in `public/build/`. No Node.js/npm needed on the server.
- All CSS and JS is compiled and minified.

### Cron Jobs (cPanel)
Add these cron jobs for scheduled tasks:
```
* * * * * cd /home/youruser/ && php artisan schedule:run >> /dev/null 2>&1
```

### Login
- URL: `https://yourdomain.com/login`
- Email: `admin@isp.com`
- Password: `password`
- **Change the password immediately after first login!**

### Storage
- File uploads go to `storage/app/public/`
- The `php artisan storage:link` command creates a symlink from `public/storage` to `storage/app/public`
- If symlink doesn't work on your host, files can't be accessed via URL (uploads still work internally)

### PHP Version
- Requires PHP 8.2+
- If your host has PHP 7.x, upgrade via cPanel → Select PHP Version

### Troubleshooting
1. **White screen / 500 error**: Check `storage/logs/laravel.log`
2. **Database errors**: Verify `.env` credentials match cPanel MySQL details
3. **CSS not loading**: Make sure `public/build/` folder exists and contains files
4. **Routes not working**: Verify `.htaccess` in root folder is present
