<?php
/**
 * Storage Link Setup for Laravel EdTech Platform on Shared Hosting
 * 
 * This script creates the necessary symbolic links for public file access.
 * On shared hosting, symbolic links might not be supported, so we'll create
 * a copy-based solution if needed.
 */

echo "Setting up storage links for shared hosting...\n";

$publicStoragePath = __DIR__ . '/public/storage';
$sourcePath = __DIR__ . '/storage/app/public';

// Check if the source directory exists
if (!is_dir($sourcePath)) {
    mkdir($sourcePath, 0755, true);
    echo "Created storage/app/public directory\n";
}

// Try to create a symbolic link first (standard Laravel approach)
if (function_exists('symlink')) {
    if (!file_exists($publicStoragePath)) {
        // Attempt to create symbolic link
        $success = @symlink($sourcePath, $publicStoragePath);
        
        if ($success) {
            echo "Successfully created symbolic link: public/storage -> storage/app/public\n";
        } else {
            // If symbolic link fails, create a directory with a fallback approach
            createCopyBasedLink($publicStoragePath, $sourcePath);
        }
    } else {
        echo "Storage link already exists\n";
    }
} else {
    // On shared hosting, symlinks might be disabled, use copy-based approach
    createCopyBasedLink($publicStoragePath, $sourcePath);
}

// Handle the Images directory references seen in the views
$imagesSource = __DIR__ . '/public/Images';
$imagesDestination = $sourcePath . '/Images';

// Create Images directory in storage if it doesn't exist
if (!is_dir($imagesSource)) {
    mkdir($imagesSource, 0755, true);
    echo "Created public/Images directory\n";
}

// If Images directory in storage doesn't exist, create it
if (!is_dir($imagesDestination)) {
    mkdir($imagesDestination, 0755, true);
    echo "Created storage/app/public/Images directory\n";
}

// Create .htaccess in public storage to prevent direct execution of PHP files
$storageHtaccess = $sourcePath . '/.htaccess';
if (!file_exists($storageHtaccess)) {
    $htaccessContent = <<<HTACCESS
# Security: Deny access to potentially dangerous file types
<FilesMatch "\.(php|php3|php4|php5|php7|phtml|pl|py|jsp|asp|sh|cgi)$">
    Require all denied
</FilesMatch>

# Allow common media file types
<FilesMatch "\.(jpg|jpeg|png|gif|webp|ico|svg|mp4|avi|mov|flv|mp3|wav|pdf|txt|doc|docx|xls|xlsx)$">
    Require all granted
</FilesMatch>
HTACCESS;
    
    file_put_contents($storageHtaccess, $htaccessContent);
    echo "Created security .htaccess in storage/app/public directory\n";
}

echo "\nStorage link setup completed!\n";
echo "Note: If your shared hosting doesn't support symbolic links, the application\n";
echo "will need to manually copy files to the public storage location.\n";

function createCopyBasedLink($publicStoragePath, $sourcePath) {
    // On shared hosting where symlinks aren't supported, we'll create a directory
    if (!file_exists($publicStoragePath)) {
        mkdir($publicStoragePath, 0755, true);
        echo "Created public/storage directory (copy-based approach)\n";
        echo "Note: You'll need to manually copy files from storage/app/public to public/storage\n";
        echo "or implement a file copy mechanism in your application.\n";
    }
}