# Docker Setup for Personal Blog

This document explains how to run the Personal Blog application using Docker with MySQL and automatic database backups.

**🎉 Automated Setup**: Everything is automated! Just configure your `.env` file and run `docker-compose up`. The setup script automatically handles composer install, npm install, key generation, migrations, seeding, asset building, and permissions. See [SETUP_AUTOMATION.md](SETUP_AUTOMATION.md) for details.

## Prerequisites

- Docker (version 20.10 or higher)
- Docker Compose (version 2.0 or higher) OR docker-compose (standalone)

**Note**: Both `docker compose` (plugin) and `docker-compose` (standalone) commands work with this setup. Use whichever is available on your server.

## Quick Start

1. **Clone the repository** (if you haven't already):
```bash
git clone https://github.com/techie829-oss/personal-bloger.git
cd personal-bloger
```

2. **Copy environment file**:
```bash
cp .env.example .env
```

3. **Update `.env` file** with Docker configuration:
```env
APP_NAME="Personal Blog"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://antecht.com

# Database Configuration (for Docker)
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=personal_blog
DB_USERNAME=laravel
DB_PASSWORD=password

# Session & Cache
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database

# SSL/Certbot Configuration
HTTP_PORT=80
HTTPS_PORT=443
CERTBOT_EMAIL=admin@antecht.com
```

4. **Build and start containers**:

   **If using Docker Compose plugin** (newer method):
   ```bash
   docker compose up -d --build
   ```

   **If using docker-compose standalone** (older method):
   ```bash
   docker-compose up -d --build
   ```

5. **Everything is automated!** The setup script automatically runs when the container starts:
   - ✅ Installs composer dependencies
   - ✅ Installs npm dependencies
   - ✅ Generates application key (if missing)
   - ✅ Sets storage and cache permissions
   - ✅ Creates storage symlink
   - ✅ Runs database migrations
   - ✅ Seeds database (if empty)
   - ✅ Builds frontend assets
   - ✅ Optimizes for production (if APP_ENV=production)

   **No manual commands needed!** Just wait for the containers to start.

6. **Set up SSL certificates** (for production with domain):
   ```bash
   chmod +x docker/ssl/init-letsencrypt.sh
   ./docker/ssl/init-letsencrypt.sh
   ```
   **Note**: Ensure your domain `antecht.com` DNS points to your server's IP before running this.

7. **Access the application**:
   - Production: `https://antecht.com` (after SSL setup)
   - Development: `http://localhost` (if not using SSL)
   - Default admin credentials:
     - Email: `admin@personalblog.com`
     - Password: `password`

## Docker Services

### Services Overview

1. **app** - Laravel PHP-FPM application container
2. **nginx** - Nginx web server with SSL support
3. **mysql** - MySQL 8.0 database server
4. **certbot** - SSL certificate management (Let's Encrypt)
5. **phpmyadmin** - Web-based MySQL administration tool (admin only)
6. **backup** - Automatic database backup service

### Service Details

#### App Service
- Based on PHP 8.2-FPM
- Includes Composer and Node.js
- Mounts the project directory for live code changes

#### Nginx Service
- Serves the Laravel application
- Configured with PHP-FPM backend
- SSL/HTTPS enabled for `antecht.com` domain
- Listens on ports 80 (HTTP) and 443 (HTTPS)
- Automatically redirects HTTP to HTTPS
- Configurable via `HTTP_PORT` and `HTTPS_PORT` in `.env`

#### Certbot Service
- Automatically manages SSL certificates from Let's Encrypt
- Renews certificates every 12 hours
- Certificates stored in `certbot_etc` volume

#### phpMyAdmin Service
- Web-based MySQL administration tool
- Accessible at `/phpmyadmin` route (admin authentication required)
- Pre-configured to connect to MySQL database
- Automatically configured to work behind reverse proxy

#### MySQL Service
- MySQL 8.0 database
- Data persisted in Docker volume `mysql_data`
- Health checks enabled
- Port 3306 exposed (configurable via `DB_PORT` in `.env`)

#### Backup Service
- Automatically backs up database every 6 hours
- Backups stored in `backup_data` Docker volume
- Backups are compressed (gzipped SQL dumps)
- Old backups (older than 7 days) are automatically deleted
- Backup schedule can be customized via `BACKUP_INTERVAL` in `.env`

## Common Commands

### Starting Services
```bash
docker-compose up -d
```

### Stopping Services
```bash
docker-compose down
```

### Viewing Logs
```bash
# All services
docker-compose logs -f

# Specific service
docker-compose logs -f app
docker-compose logs -f mysql
docker-compose logs -f nginx
docker-compose logs -f backup
```

### Running Artisan Commands
```bash
docker-compose exec app php artisan [command]
```

### Running Composer Commands
```bash
docker-compose exec app composer [command]
```

### Running NPM Commands
```bash
docker-compose exec app npm [command]
```

### Accessing MySQL
```bash
# Using MySQL client
docker-compose exec mysql mysql -u laravel -ppassword personal_blog

# Or as root
docker-compose exec mysql mysql -u root -prootpassword
```

### Accessing Container Shell
```bash
docker-compose exec app bash
```

## Database Backups

### Automatic Backups

Backups run automatically every 6 hours and are stored in the `backup_data` Docker volume.

### Manual Backup

To create a manual backup:
```bash
docker-compose exec backup /backup.sh
```

### List Backups

Backups are stored in the Docker volume. To access them:
```bash
# Copy backup from container
docker-compose exec backup ls -lh /backups

# Or copy to host
docker cp personal-bloger-backup:/backups ./local-backups
```

### Restore from Backup

To restore a database backup:
```bash
# Extract the backup file from container
docker cp personal-bloger-backup:/backups/database_backup.sql.gz ./restore.sql.gz

# Decompress
gunzip restore.sql.gz

# Restore to database
docker-compose exec -T mysql mysql -u laravel -ppassword personal_blog < restore.sql
```

### Customizing Backup Schedule

Edit `docker-compose.yml` and change the `BACKUP_INTERVAL` environment variable:

```yaml
environment:
  - BACKUP_INTERVAL="0 */6 * * *"  # Every 6 hours
  # - BACKUP_INTERVAL="0 2 * * *"  # Daily at 2 AM
  # - BACKUP_INTERVAL="*/30 * * * *"  # Every 30 minutes
```

Cron format: `minute hour day month weekday`

## SSL Certificate Setup

For production deployment with the domain `antecht.com`, SSL certificates are required.

### Prerequisites
- Domain DNS must point to your server's IP address
- Ports 80 and 443 must be open and accessible

### Setup Steps

1. **Ensure domain points to your server**:
   ```bash
   dig antecht.com
   ```

2. **Run the SSL initialization script**:
   ```bash
   chmod +x docker/ssl/init-letsencrypt.sh
   ./docker/ssl/init-letsencrypt.sh
   ```

3. **Update `.env` file**:
   ```env
   APP_URL=https://antecht.com
   APP_ENV=production
   APP_DEBUG=false
   ```

The script will:
- Create initial dummy certificates
- Start nginx
- Request real certificates from Let's Encrypt
- Configure automatic renewal

Certificates are automatically renewed by the certbot service. See [docker/ssl/README.md](docker/ssl/README.md) for detailed SSL documentation.

## Environment Variables

Key environment variables you can customize in `.env`:

```env
# Application
APP_URL=https://antecht.com    # Application URL (use https for production)
APP_ENV=production              # Application environment
APP_DEBUG=false                 # Debug mode (false for production)

# HTTP/HTTPS Ports
HTTP_PORT=80                    # HTTP port (for redirects and certbot)
HTTPS_PORT=443                  # HTTPS port

# Database
DB_DATABASE=personal_blog       # Database name
DB_USERNAME=laravel             # Database user
DB_PASSWORD=password            # Database password
DB_PORT=3306                    # MySQL port

# SSL/Certbot
CERTBOT_EMAIL=admin@antecht.com # Email for certificate notifications

# Backup
BACKUP_INTERVAL="0 */6 * * *"   # Backup schedule (cron format)
```

## Production Deployment

For production deployment:

1. **Update `.env` file**:
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
```

2. **Start services**:

   **Using Docker Compose plugin:**
   ```bash
   docker compose up -d --build
   ```

   **Using docker-compose standalone:**
   ```bash
   docker-compose up -d --build
   ```

3. **Run migrations** (if not already done by automated setup):

   **Using Docker Compose plugin:**
   ```bash
   docker compose exec app php artisan migrate --force
   ```

   **Using docker-compose standalone:**
   ```bash
   docker-compose exec app php artisan migrate --force
   ```

4. **Optimize application** (automated in setup script for production, but can run manually):

   **Using Docker Compose plugin:**
   ```bash
   docker compose exec app php artisan config:cache
   docker compose exec app php artisan route:cache
   docker compose exec app php artisan view:cache
   ```

   **Using docker-compose standalone:**
   ```bash
   docker-compose exec app php artisan config:cache
   docker-compose exec app php artisan route:cache
   docker-compose exec app php artisan view:cache
   ```

## Troubleshooting

### Permission Issues

**Using Docker Compose plugin:**
```bash
docker compose exec app chmod -R 775 storage bootstrap/cache
docker compose exec app chown -R www-data:www-data storage bootstrap/cache
```

**Using docker-compose standalone:**
```bash
docker-compose exec app chmod -R 775 storage bootstrap/cache
docker-compose exec app chown -R www-data:www-data storage bootstrap/cache
```

### Database Connection Issues
Ensure MySQL service is healthy:
```bash
docker-compose ps mysql
docker-compose logs mysql
```

### Clear Cache

**Using Docker Compose plugin:**
```bash
docker compose exec app php artisan cache:clear
docker compose exec app php artisan config:clear
docker compose exec app php artisan route:clear
docker compose exec app php artisan view:clear
```

**Using docker-compose standalone:**
```bash
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan config:clear
docker-compose exec app php artisan route:clear
docker-compose exec app php artisan view:clear
```

### Rebuild Containers
```bash
docker-compose down -v
docker-compose up -d --build
```

### View Backup Logs
```bash
docker-compose logs backup
```

## phpMyAdmin Access

phpMyAdmin is integrated into the application and accessible to admin users only.

### Accessing phpMyAdmin

1. **Login as admin** to your Laravel application
2. **Navigate to** `/phpmyadmin` in your browser
3. You'll be automatically authenticated and can manage your MySQL database

**Security Note**: Only users with admin role can access phpMyAdmin. The route is protected by Laravel's authentication and admin middleware.

### Default Connection

phpMyAdmin is pre-configured to connect to your MySQL database using the credentials from your `.env` file:
- Host: `mysql` (internal Docker network)
- User: From `DB_USERNAME` environment variable
- Password: From `DB_PASSWORD` environment variable

**Note**: The phpMyAdmin interface will auto-login using these credentials, so you don't need to enter them manually.

## Volumes

Docker volumes used:
- `mysql_data` - MySQL database files
- `backup_data` - Database backup files

To remove all data and start fresh:
```bash
docker-compose down -v
```

## Network

All services communicate through the `personal-bloger-network` Docker network.

## Security Notes

- Change default database passwords in production
- Use strong passwords for MySQL root user
- Keep `.env` file secure and never commit it
- Regularly update Docker images
- Review backup retention policy

