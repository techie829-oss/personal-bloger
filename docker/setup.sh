#!/bin/bash
set -e

echo "========================================="
echo "Laravel Application Setup"
echo "========================================="

# Colors for output
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Wait for MySQL to be ready
echo -e "${YELLOW}Waiting for MySQL to be ready...${NC}"
max_attempts=30
attempt=0
while [ $attempt -lt $max_attempts ]; do
    if php artisan db:show 2>/dev/null || mysqladmin ping -h"${DB_HOST:-mysql}" -u"${DB_USERNAME:-laravel}" -p"${DB_PASSWORD:-password}" --silent 2>/dev/null; then
        echo -e "${GREEN}MySQL is ready!${NC}"
        break
    fi
    attempt=$((attempt + 1))
    if [ $attempt -eq $max_attempts ]; then
        echo -e "${YELLOW}MySQL not ready after $max_attempts attempts, continuing anyway...${NC}"
        break
    fi
    echo "Attempt $attempt/$max_attempts - Waiting for MySQL..."
    sleep 2
done

# Install/update composer dependencies
if [ ! -d "vendor" ] || [ ! -f "vendor/autoload.php" ]; then
    echo -e "${YELLOW}Installing composer dependencies...${NC}"
    composer install --no-interaction --prefer-dist --optimize-autoloader
else
    echo -e "${GREEN}Composer dependencies already installed${NC}"
fi

# Install/update npm dependencies
if [ ! -d "node_modules" ] || [ ! -f "node_modules/.package-lock.json" ]; then
    echo -e "${YELLOW}Installing npm dependencies...${NC}"
    npm install
else
    echo -e "${GREEN}NPM dependencies already installed${NC}"
fi

# Generate application key if not set
if ! grep -q "APP_KEY=base64:" .env 2>/dev/null || [ -z "$(grep 'APP_KEY=base64:' .env 2>/dev/null | cut -d '=' -f2)" ]; then
    echo -e "${YELLOW}Generating application key...${NC}"
    php artisan key:generate --force
else
    echo -e "${GREEN}Application key already exists${NC}"
fi

# Set proper permissions
echo -e "${YELLOW}Setting storage and cache permissions...${NC}"
chmod -R 775 storage bootstrap/cache 2>/dev/null || true
chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true

# Create storage link if it doesn't exist
if [ ! -L "public/storage" ]; then
    echo -e "${YELLOW}Creating storage symlink...${NC}"
    php artisan storage:link || true
else
    echo -e "${GREEN}Storage symlink already exists${NC}"
fi

# Run migrations
echo -e "${YELLOW}Running database migrations...${NC}"
php artisan migrate --force || true

# Run seeders (check if users table is empty)
USER_COUNT=$(php artisan tinker --execute="try { echo DB::table('users')->count(); } catch (Exception \$e) { echo '0'; }" 2>/dev/null | tail -1 | tr -d '[:space:]' || echo "0")
if [ -z "$USER_COUNT" ] || [ "$USER_COUNT" = "0" ]; then
    echo -e "${YELLOW}Database appears empty, running seeders...${NC}"
    php artisan db:seed --force || true
else
    echo -e "${GREEN}Database already has data (users: $USER_COUNT), skipping seeders${NC}"
fi

# Build frontend assets (always build for production, or if build directory is missing)
if [ "${APP_ENV:-local}" = "production" ] || [ ! -d "public/build" ] || [ -z "$(ls -A public/build 2>/dev/null)" ]; then
    echo -e "${YELLOW}Building frontend assets...${NC}"
    npm run build
else
    echo -e "${GREEN}Frontend assets already built${NC}"
fi

# Cache configuration for production
if [ "${APP_ENV:-local}" = "production" ]; then
    echo -e "${YELLOW}Optimizing application for production...${NC}"
    php artisan config:cache || true
    php artisan route:cache || true
    php artisan view:cache || true
else
    echo -e "${YELLOW}Clearing caches for development...${NC}"
    php artisan config:clear || true
    php artisan route:clear || true
    php artisan view:clear || true
fi

echo -e "${GREEN}=========================================${NC}"
echo -e "${GREEN}Setup completed successfully!${NC}"
echo -e "${GREEN}=========================================${NC}"
