# Laravel EdTech Platform - Production Deployment Guide for Shared Hosting (cPanel)

## 📋 Final Deployment-Ready Folder Structure

```
your-domain.com/ (root directory, often public_html/)
├── .htaccess (security configuration)
├── index.php (Laravel front controller)
├── assets/ (CSS, JS files)
│   ├── css/
│   └── js/
├── Images/ (public images)
└── js/ (WebRTC functionality)

laravel-app/ (parent directory, NOT accessible via web)
├── app/
├── bootstrap/
│   └── cache/
├── config/
├── database/
├── public/ -> linked to your-domain.com/ (this is handled during deployment)
├── resources/
├── routes/
├── storage/ (protected, not web accessible)
│   ├── app/
│   ├── framework/
│   └── logs/
├── vendor/
├── .env (protected, not web accessible)
├── artisan
├── composer.json
├── composer.lock
└── phpunit.xml
```

## 📤 Files to Upload to public_html/

### Directly upload to public_html/:
- All contents of your Laravel project's `public/` directory
- .htaccess (security configuration)
- assets/ directory (CSS, JS)
- Images/ directory (public images)
- js/ directory (WebRTC functionality)

### Keep outside public_html/ (in parent directory):
- app/
- bootstrap/
- config/
- database/
- resources/
- routes/
- storage/ (CRITICAL: must be outside web root)
- vendor/
- .env (CRITICAL: must be outside web root)
- artisan
- composer.json
- composer.lock
- phpunit.xml
- All other project files

## ✅ Safe Deployment Checklist for cPanel

### Pre-Deployment:
- [ ] Backup existing website files and database
- [ ] Ensure your hosting plan supports PHP 8.2+
- [ ] Verify you have SSH access (recommended) or file manager access
- [ ] Confirm your hosting supports .htaccess files (Apache with mod_rewrite)
- [ ] Prepare your database credentials

### File Upload:
- [ ] Upload Laravel application files to a directory above public_html
- [ ] Upload only public/ directory contents to public_html/
- [ ] Verify file permissions (755 for directories, 644 for files)
- [ ] Ensure sensitive directories are NOT in public_html/

### Environment Configuration:
- [ ] Create .env file in the parent directory (NOT in public_html)
- [ ] Set APP_ENV=production
- [ ] Set APP_DEBUG=false
- [ ] Configure database connection settings
- [ ] Set proper APP_URL (https://yourdomain.com)
- [ ] Generate application key with `php artisan key:generate`

### Database Setup:
- [ ] Create MySQL database in cPanel
- [ ] Create database user and assign privileges
- [ ] Update .env with database credentials
- [ ] Run migrations: `php artisan migrate --force`

### Security Configuration:
- [ ] Run `php security-configuration.php` to create security .htaccess files
- [ ] Verify .env file is not accessible via web browser
- [ ] Test that storage/ directory is not accessible via web browser
- [ ] Verify vendor/ directory is not accessible via web browser

### Optimization:
- [ ] Run `php deploy-production.php` to optimize the application
- [ ] Run `php artisan config:cache`
- [ ] Run `php artisan route:cache` (if no closures in routes)
- [ ] Run `php artisan view:cache`
- [ ] Run `composer install --no-dev --optimize-autoloader`

### Storage Link Setup:
- [ ] Run `php setup-storage-links.php` to create storage links
- [ ] Test file upload functionality
- [ ] Verify images and files are accessible via /storage/ URL

### Testing:
- [ ] Test admin login at /admin/login
- [ ] Test user dashboard access
- [ ] Test course enrollment functionality
- [ ] Test exam functionality
- [ ] Test file upload functionality
- [ ] Verify all CSS and JS assets load properly
- [ ] Test WebRTC functionality

## 🔄 Rollback Safety Notes

### Before Deploying:
- Keep backup copies of your current working application
- Export your current database before running migrations
- Document your current working configuration

### Quick Rollback Steps:
1. **Database Rollback**: Run `php artisan migrate:rollback` if new migrations caused issues
2. **Code Rollback**: Replace files with your backup copies
3. **Environment Rollback**: Restore your previous .env file
4. **Cache Clear**: Run `php artisan cache:clear` and `php artisan config:clear`

### Emergency Access:
- If site is completely down, access via SSH/terminal in cPanel
- Use `php artisan down` to enable maintenance mode while fixing
- Use `php artisan up` to bring site back up after fixes
- Check logs in storage/logs/ for error details

### Safe Deployment Practices:
- Test deployment process on staging environment first
- Deploy during low-traffic periods
- Have database backup ready before running migrations
- Monitor application after deployment
- Keep deployment script output for troubleshooting

## 🔧 Common Issues and Solutions

### If you get "500 Internal Server Error":
- Check file permissions (directories 755, files 644)
- Check storage/ and bootstrap/cache/ are writable
- Check .htaccess files are properly configured
- Check PHP error logs in cPanel

### If CSS/JS files don't load:
- Verify asset() helper function is used in Blade templates
- Check public/ directory contains all assets
- Ensure .htaccess allows access to assets

### If file uploads fail:
- Verify storage/app/public/ directory exists and is writable
- Check storage/app/public/ has proper permissions
- Confirm public/storage link is working

### If database connection fails:
- Verify database credentials in .env file
- Confirm database user has proper permissions
- Check if database server is accessible from your hosting account

## 🚀 Post-Deployment Tasks

- [ ] Update DNS if needed
- [ ] Set up SSL certificate in cPanel
- [ ] Configure email settings in .env
- [ ] Test contact form functionality
- [ ] Verify all user registration/login flows
- [ ] Test all admin panel functionality
- [ ] Set up automated backups
- [ ] Monitor application performance