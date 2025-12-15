# Automated Setup Guide

This Laravel application now includes **fully automated setup** - no manual commands needed!

## What Gets Automated

When you run `docker-compose up -d --build`, the setup script automatically:

1. ✅ **Waits for MySQL** to be ready
2. ✅ **Installs Composer dependencies** (`composer install`)
3. ✅ **Installs NPM dependencies** (`npm install`)
4. ✅ **Generates application key** (`php artisan key:generate`) - if missing
5. ✅ **Sets storage permissions** (`chmod 775 storage bootstrap/cache`)
6. ✅ **Creates storage symlink** (`php artisan storage:link`)
7. ✅ **Runs database migrations** (`php artisan migrate`)
8. ✅ **Seeds database** (`php artisan db:seed`) - only if database is empty
9. ✅ **Builds frontend assets** (`npm run build`)
10. ✅ **Optimizes for production** - if `APP_ENV=production`:
    - `php artisan config:cache`
    - `php artisan route:cache`
    - `php artisan view:cache`

## What You Need to Do

### Step 1: Copy .env file
```bash
cp .env.example .env
```

### Step 2: Update .env with your settings

**Minimum required settings:**
```env
APP_NAME="Personal Blog"
APP_ENV=production
APP_URL=https://antecht.com
APP_DEBUG=false

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=personal_blog
DB_USERNAME=laravel
DB_PASSWORD=your_secure_password
```

### Step 3: Start Docker
```bash
docker-compose up -d --build
```

**That's it!** Everything else is automated.

## First Time Setup Flow

1. Copy `.env.example` to `.env`
2. Update database credentials and APP_URL in `.env`
3. Run `docker-compose up -d --build`
4. Wait for containers to start (setup script runs automatically)
5. Access your application at `https://antecht.com` or `http://localhost`

## What Happens on Subsequent Starts

The setup script is **smart** and only runs what's needed:
- ✅ Skips composer/npm install if dependencies already exist
- ✅ Skips key generation if APP_KEY is already set
- ✅ Skips database seeding if data already exists
- ✅ Skips asset building if build files exist (unless production)
- ✅ Always runs migrations to keep database up to date

## Manual Override

If you need to manually run setup steps, you can still use:
```bash
docker-compose exec app composer install
docker-compose exec app npm install
docker-compose exec app php artisan migrate
docker-compose exec app php artisan db:seed
docker-compose exec app npm run build
```

But with the automated setup, you typically won't need to!

