<?php
/**
 * Security Configuration for Laravel EdTech Platform on Shared Hosting
 * 
 * This script creates security files and configurations for production deployment.
 */

echo "Setting up security configurations...\n";

// Create .htaccess file for the public directory to enhance security
$publicHtaccess = __DIR__ . '/public/.htaccess';
if (!file_exists($publicHtaccess)) {
    $htaccessContent = <<<HTACCESS
Options -Indexes

<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Redirect HTTP to HTTPS if SSL is available
    # Uncomment the following lines if you have SSL enabled
    # RewriteCond %{HTTPS} off
    # RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Redirect Trailing Slashes If Not A Folder...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Send Requests To Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>

<IfModule mod_headers.c>
    # Security Headers
    Header always set X-Content-Type-Options nosniff
    Header always set X-Frame-Options DENY
    Header always set X-XSS-Protection "1; mode=block"
    Header always set Referrer-Policy "strict-origin-when-cross-origin"
    
    # Prevent access to sensitive files
    <FilesMatch "^\.">
        Require all denied
    </FilesMatch>
    
    # Prevent access to sensitive extensions
    <FilesMatch "\.(env|config|ini|log|sql|bak|backup|old|dist|example)$">
        Require all denied
    </FilesMatch>
</IfModule>

# Deny access to storage directory from web requests
<Directory "storage/">
    Require all denied
</Directory>

# Deny access to sensitive directories
<Directory "bootstrap/cache/">
    Require all denied
</Directory>

<Directory "vendor/">
    Require all denied
</Directory>
HTACCESS;

    file_put_contents($publicHtaccess, $htaccessContent);
    echo "Created security-enhanced .htaccess in public directory\n";
} else {
    echo "Public .htaccess already exists, skipping creation\n";
}

// Create .htaccess for the root directory to prevent direct access to sensitive files
$rootHtaccess = __DIR__ . '/.htaccess';
$rootHtaccessContent = <<<ROOT_HTACCESS
# Prevent directory browsing
Options -Indexes

# Deny access to sensitive files
<FilesMatch "^\.">
    Require all denied
</FilesMatch>

<FilesMatch "(^\.env$|\.env\.backup$|\.env\.prod$|\.env\.production$|\.env\.local$|\.env\.dev$|\.env\.development$|composer\.lock$|composer\.json$|artisan$|server\.php$|\.git$|\.gitignore$|\.gitattributes$|\.editorconfig$)">
    Require all denied
</FilesMatch>

# Prevent access to storage directory from the web root
<Directory "storage/">
    Require all denied
</Directory>

# Prevent access to bootstrap/cache directory
<Directory "bootstrap/cache/">
    Require all denied
</Directory>

# Prevent access to vendor directory
<Directory "vendor/">
    Require all denied
</Directory>
ROOT_HTACCESS;

file_put_contents($rootHtaccess, $rootHtaccessContent);
echo "Created security .htaccess in root directory\n";

// Create .htaccess for storage directory
$storageHtaccess = __DIR__ . '/storage/.htaccess';
$storageHtaccessContent = <<<STORAGE_HTACCESS
# Deny all access to the storage directory by default
Require all denied

# But allow access to the public storage symlink
<Directory "app/public/">
    Options Indexes FollowSymLinks
    AllowOverride All
    Require all granted
</Directory>
STORAGE_HTACCESS;

file_put_contents($storageHtaccess, $storageHtaccessContent);
echo "Created security .htaccess in storage directory\n";

// Create .htaccess for bootstrap/cache directory
$bootstrapHtaccess = __DIR__ . '/bootstrap/cache/.htaccess';
$bootstrapHtaccessContent = <<<BOOTSTRAP_HTACCESS
# Deny all access to the bootstrap cache directory
Require all denied
BOOTSTRAP_HTACCESS;

file_put_contents($bootstrapHtaccess, $bootstrapHtaccessContent);
echo "Created security .htaccess in bootstrap/cache directory\n";

echo "\nSecurity configurations completed!\n";
echo "Note: These .htaccess files will prevent direct access to sensitive files and directories.\n";
echo "Make sure your shared hosting supports .htaccess files (Apache with mod_rewrite and mod_headers).\n";