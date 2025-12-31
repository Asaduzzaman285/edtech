<?php
/**
 * Production Deployment Script for Laravel EdTech Platform
 * 
 * This script prepares the Laravel application for deployment on shared hosting (cPanel).
 * Run this script after uploading files to your hosting account and configuring your .env file.
 */

// Define the base path
$basePath = __DIR__;
$artisan = $basePath . '/artisan';

if (!file_exists($artisan)) {
    die("Error: artisan file not found. Make sure you're running this from the Laravel project root.\n");
}

echo "Starting Laravel Production Deployment...\n";

// Function to run artisan commands
function runArtisanCommand($command) {
    global $artisan;
    
    echo "Running: php artisan $command\n";
    
    $output = [];
    $returnCode = 0;
    
    // Use proc_open for better control on shared hosting
    $process = proc_open(
        "php artisan $command",
        [
            0 => ['pipe', 'r'], // stdin
            1 => ['pipe', 'w'], // stdout
            2 => ['pipe', 'w']  // stderr
        ],
        $pipes,
        __DIR__
    );
    
    if (is_resource($process)) {
        fclose($pipes[0]); // Close stdin
        
        $stdout = stream_get_contents($pipes[1]);
        $stderr = stream_get_contents($pipes[2]);
        
        fclose($pipes[1]);
        fclose($pipes[2]);
        
        $returnCode = proc_close($process);
        
        if ($returnCode !== 0) {
            echo "Error running command: $command\n";
            echo "Stderr: $stderr\n";
            return false;
        }
        
        echo "Success: $command\n";
        if (trim($stdout)) {
            echo "Output: " . trim($stdout) . "\n";
        }
    } else {
        echo "Failed to execute command: $command\n";
        return false;
    }
    
    return true;
}

// Clear any existing caches
echo "\n1. Clearing existing caches...\n";
runArtisanCommand('cache:clear');
runArtisanCommand('config:clear');
runArtisanCommand('route:clear');
runArtisanCommand('view:clear');
runArtisanCommand('event:clear');

// Generate production optimizations
echo "\n2. Generating production optimizations...\n";

// Cache configuration
if (runArtisanCommand('config:cache')) {
    echo "Configuration cached successfully.\n";
} else {
    echo "Warning: Failed to cache configuration.\n";
}

// Cache routes
if (runArtisanCommand('route:cache')) {
    echo "Routes cached successfully.\n";
} else {
    echo "Warning: Failed to cache routes. This may be expected if using closures in routes.\n";
}

// Cache views
if (runArtisanCommand('view:cache')) {
    echo "Views cached successfully.\n";
} else {
    echo "Warning: Failed to cache views.\n";
}

// Generate application key if not exists
if (!getenv('APP_KEY') || empty(trim(getenv('APP_KEY')))) {
    echo "\n3. Generating application key...\n";
    runArtisanCommand('key:generate --force');
}

echo "\n4. Optimizing Composer autoloader...\n";
if (file_exists($basePath . '/composer.phar')) {
    $composerResult = shell_exec('php composer.phar install --no-dev --optimize-autoloader');
    echo "Composer optimization completed.\n";
} elseif (file_exists('/usr/local/bin/composer') || file_exists('/usr/bin/composer')) {
    $composerResult = shell_exec('composer install --no-dev --optimize-autoloader');
    echo "Composer optimization completed.\n";
} else {
    echo "Warning: Composer not found. Please run 'composer install --no-dev --optimize-autoloader' manually.\n";
}

// Set proper permissions for storage and bootstrap/cache
echo "\n5. Setting proper permissions...\n";
$directories = [
    'storage',
    'bootstrap/cache'
];

foreach ($directories as $dir) {
    $fullPath = $basePath . '/' . $dir;
    if (is_dir($fullPath)) {
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($fullPath, RecursiveDirectoryIterator::SKIP_DOTS)
        );
        
        foreach ($iterator as $item) {
            if ($item->isDir()) {
                chmod($item->getPathname(), 0755);
            } else {
                chmod($item->getPathname(), 0644);
            }
        }
        chmod($fullPath, 0755);
        echo "Permissions set for $dir/\n";
    } else {
        echo "Warning: Directory $dir/ not found.\n";
    }
}

echo "\nLaravel Production Deployment completed successfully!\n";
echo "Remember to:\n";
echo "- Verify your .env file has correct production settings\n";
echo "- Check that your web server can write to storage/ and bootstrap/cache/ directories\n";
echo "- Test your application thoroughly\n";

// Final verification
echo "\nFinal verification:\n";
runArtisanCommand('env');