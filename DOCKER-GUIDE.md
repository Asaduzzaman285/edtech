# Docker Setup Guide for EdTech Laravel Project

## Prerequisites
- Docker installed
- Docker Compose installed

## Quick Start

### 1. Build and Run Containers
```bash
docker-compose up -d --build
```

### 2. Access the Application
- Web App: http://localhost:8000
- MySQL: localhost:3306 (from your apps)

### 3. Database Setup
```bash
# Run migrations
docker-compose exec app php artisan migrate

# Seed database (if seeders exist)
docker-compose exec app php artisan db:seed
```

### 4. Install Dependencies (if needed)
```bash
# Composer
docker-compose exec app composer install

# NPM
docker-compose exec app npm install
docker-compose exec app npm run build
```

## Common Commands

### Stop Containers
```bash
docker-compose down
```

### Stop & Remove Data
```bash
docker-compose down -v
```

### View Logs
```bash
docker-compose logs -f app
```

### Run Artisan Commands
```bash
docker-compose exec app php artisan <command>
```

### Run Tests
```bash
docker-compose exec app php artisan test
```

### Access Container Shell
```bash
docker-compose exec app bash
```

## Environment Variables
Edit `docker-compose.yml` environment section to modify:
- APP_ENV
- APP_DEBUG
- Database credentials
- etc.

## Production Deployment
For production, you'll need to:
1. Remove `APP_DEBUG=true`
2. Use proper database backups
3. Configure proper file permissions
4. Use environment variables from `.env`
5. Consider using nginx instead of Apache
6. Add SSL/HTTPS configuration
