#!/bin/bash
# Storage permissions setup script for shared hosting

echo "Setting up storage permissions for shared hosting..."

# Create necessary directories if they don't exist
mkdir -p storage/app/public
mkdir -p storage/framework/cache
mkdir -p storage/framework/sessions
mkdir -p storage/framework/views
mkdir -p bootstrap/cache

# Set proper permissions for storage directory
# On shared hosting, typically 755 for directories and 644 for files
# But for Laravel storage, we need write access for the web server
chmod -R 755 storage/
chmod -R 755 bootstrap/cache/

# Ensure specific directories have write permissions for web server
chmod -R 775 storage/framework/
chmod -R 775 storage/logs/
chmod -R 775 bootstrap/cache/

# Create a sample .gitignore in storage to prevent committing
cat > storage/.gitignore << EOF
.Laravel.Swapped
*~
**/vendor/**
**/node_modules/**
**/npm-debug.log*
**/.env*.local
**/.env*.prod
**/.env*.production
**/!.env
**/!.env.local
**/!.env.*.local
**/!.env.test
**/!.env.testing
**/!.env.local.testing
**/!.env.production
**/!.env.prod
**/!.gitignore
**/artisan
**/composer.phar
**/package-lock.json
**/yarn.lock
**/server.php
**/storage/*.key
**/storage/logs/*.txt
**/storage/logs/*.log
**/storage/framework/cache/data/*
**/storage/framework/sessions/*
**/storage/framework/views/*
**/storage/app/public/*
**/bootstrap/cache/*
**/public/storage
EOF

echo "Storage permissions setup completed!"
echo "Note: On shared hosting, you may need to contact your hosting provider"
echo "if you encounter permission issues, as some hosts have specific requirements."