# Docker Setup Guide

Complete guide for running Personal Blog with Docker, MySQL, SSL, and automatic backups.

## Table of Contents

1. [Quick Start](#quick-start)
2. [Prerequisites](#prerequisites)
3. [Automated Setup](#automated-setup)
4. [Docker Services](#docker-services)
5. [Common Commands](#common-commands)
6. [SSL Certificate Setup](#ssl-certificate-setup)
7. [Nginx Reverse Proxy (Multiple Sites)](#nginx-reverse-proxy-multiple-sites)
8. [Database Backups](#database-backups)
9. [phpMyAdmin Access](#phpmyadmin-access)
10. [Troubleshooting](#troubleshooting)

---

## Quick Start

1. **Copy environment file:**
   ```bash
   cp .env.example .env
   ```

2. **Update `.env` file:**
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
   
   HTTP_PORT=80
   HTTPS_PORT=443
   CERTBOT_EMAIL=admin@antecht.com
   ```

3. **Start containers:**
   ```bash
   docker compose up -d --build
   # OR
   docker-compose up -d --build
   ```

4. **Access application:**
   - `http://localhost` or `https://antecht.com`
   - Default admin: `admin@personalblog.com` / `password`

## Prerequisites

- Docker (version 20.10+)
- Docker Compose (plugin) OR docker-compose (standalone)

**Note**: Both `docker compose` (space) and `docker-compose` (hyphen) work.

### Installing Docker (if needed)

```bash
apt-get update
apt-get install -y ca-certificates curl gnupg lsb-release
install -m 0755 -d /etc/apt/keyrings
curl -fsSL https://download.docker.com/linux/ubuntu/gpg | gpg --dearmor -o /etc/apt/keyrings/docker.gpg
chmod a+r /etc/apt/keyrings/docker.gpg
echo "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.gpg] https://download.docker.com/linux/ubuntu $(lsb_release -cs) stable" | tee /etc/apt/sources.list.d/docker.list > /dev/null
apt-get update
apt-get install -y docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin
systemctl start docker
systemctl enable docker
```

## Automated Setup

The setup script automatically runs on container start and handles:

- ✅ Waits for MySQL to be ready
- ✅ Installs Composer dependencies
- ✅ Installs NPM dependencies
- ✅ Generates application key (if missing)
- ✅ Sets storage and cache permissions
- ✅ Creates storage symlink
- ✅ Runs database migrations
- ✅ Seeds database (only if empty)
- ✅ Builds frontend assets
- ✅ Optimizes for production (if APP_ENV=production)

**No manual commands needed!** The script is smart and skips steps that are already done.

## Docker Services

1. **app** - Laravel PHP-FPM application
2. **nginx** - Web server with SSL support
3. **mysql** - MySQL 8.0 database
4. **certbot** - SSL certificate management (Let's Encrypt)
5. **phpmyadmin** - Database admin tool (admin-only at `/phpmyadmin`)
6. **backup** - Automatic database backups every 6 hours

## Common Commands

### Start/Stop Services

```bash
# Start (using plugin or standalone)
docker compose up -d --build
docker-compose up -d --build

# Stop
docker compose down
docker-compose down

# Restart
docker compose restart
docker-compose restart
```

### View Logs

```bash
# All services
docker compose logs -f

# Specific service
docker compose logs -f app
docker compose logs -f mysql
docker compose logs -f nginx
```

### Run Commands

```bash
# Artisan commands
docker compose exec app php artisan [command]

# Composer
docker compose exec app composer [command]

# NPM
docker compose exec app npm [command]

# MySQL access
docker compose exec mysql mysql -u laravel -ppassword personal_blog
```

### Check Status

```bash
docker compose ps
```

## SSL Certificate Setup

### Using Docker SSL (Recommended for single site)

1. **Ensure domain DNS points to server:**
   ```bash
   dig antecht.com
   ```

2. **Run SSL setup script:**
   ```bash
   chmod +x docker/ssl/init-letsencrypt.sh
   ./docker/ssl/init-letsencrypt.sh
   ```

3. **Update `.env`:**
   ```env
   APP_URL=https://antecht.com
   HTTP_PORT=80
   HTTPS_PORT=443
   ```

Certificates auto-renew every 12 hours via certbot service.

## Nginx Reverse Proxy (Multiple Sites)

If you have multiple sites and want to use existing Nginx on port 80/443:

1. **Keep Docker on ports 8080/8443** (default):
   ```env
   HTTP_PORT=8080
   HTTPS_PORT=8443
   ```

2. **Configure existing Nginx** (`/etc/nginx/sites-available/antecht.com`):
   ```nginx
   server {
       listen 80;
       server_name antecht.com www.antecht.com;
       
       location /.well-known/acme-challenge/ {
           root /var/www/html;
       }
       
       location / {
           return 301 https://$server_name$request_uri;
       }
   }
   
   server {
       listen 443 ssl http2;
       server_name antecht.com www.antecht.com;
       
       ssl_certificate /etc/letsencrypt/live/antecht.com/fullchain.pem;
       ssl_certificate_key /etc/letsencrypt/live/antecht.com/privkey.pem;
       
       location / {
           proxy_pass http://localhost:8080;
           proxy_set_header Host $host;
           proxy_set_header X-Real-IP $remote_addr;
           proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
           proxy_set_header X-Forwarded-Proto $scheme;
       }
   }
   ```

3. **Enable site:**
   ```bash
   sudo ln -s /etc/nginx/sites-available/antecht.com /etc/nginx/sites-enabled/
   sudo nginx -t
   sudo systemctl reload nginx
   ```

4. **Set up SSL on host Nginx:**
   ```bash
   sudo certbot --nginx -d antecht.com -d www.antecht.com
   ```

## Database Backups

### Automatic Backups

- Runs every 6 hours
- Stored in `backup_data` volume
- Compressed (gzipped SQL dumps)
- Auto-deletes backups older than 7 days

### Manual Backup

```bash
docker compose exec backup /backup.sh
```

### List Backups

```bash
docker compose exec backup ls -lh /backups
```

### Restore Backup

```bash
docker cp personal-bloger-backup:/backups/database_backup.sql.gz ./restore.sql.gz
gunzip restore.sql.gz
docker compose exec -T mysql mysql -u laravel -ppassword personal_blog < restore.sql
```

### Customize Backup Schedule

Edit `docker-compose.yml`:
```yaml
environment:
  - BACKUP_INTERVAL="0 */6 * * *"  # Every 6 hours
  # - BACKUP_INTERVAL="0 2 * * *"  # Daily at 2 AM
```

## phpMyAdmin Access

1. Login as admin to Laravel app
2. Navigate to `/phpmyadmin`
3. Automatically authenticated with database credentials

**Security**: Only admin users can access. Protected by Laravel middleware.

## Troubleshooting

### Port Already in Use

**Error:** `failed to bind host port 0.0.0.0:80/tcp: address already in use`

**Check what's using port:**
```bash
sudo lsof -i :80
sudo netstat -tulpn | grep :80
```

**Solutions:**
- Use different ports (8080/8443) - already set as default
- Stop conflicting service: `sudo systemctl stop nginx`
- Use reverse proxy (see [Nginx Reverse Proxy](#nginx-reverse-proxy-multiple-sites))

### Permission Issues

```bash
docker compose exec app chmod -R 775 storage bootstrap/cache
docker compose exec app chown -R www-data:www-data storage bootstrap/cache
```

### Database Connection Issues

```bash
docker compose ps mysql
docker compose logs mysql
docker compose exec mysql mysql -u laravel -ppassword personal_blog
```

### Container Won't Start

```bash
docker compose logs
docker compose logs app
docker compose logs mysql
```

### Clear Cache

```bash
docker compose exec app php artisan cache:clear
docker compose exec app php artisan config:clear
docker compose exec app php artisan route:clear
docker compose exec app php artisan view:clear
```

### Docker Service Not Running

```bash
sudo systemctl status docker
sudo systemctl start docker
sudo systemctl enable docker
```

### Rebuild Everything

```bash
docker compose down -v
docker compose up -d --build
```

**Warning**: `down -v` removes all volumes and data!

### View Backup Logs

```bash
docker compose logs backup
```

## Environment Variables

Key variables in `.env`:

```env
# Application
APP_URL=https://antecht.com
APP_ENV=production
APP_DEBUG=false

# Database
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=personal_blog
DB_USERNAME=laravel
DB_PASSWORD=password

# Ports
HTTP_PORT=80
HTTPS_PORT=443

# SSL
CERTBOT_EMAIL=admin@antecht.com

# Backup
BACKUP_INTERVAL="0 */6 * * *"
```

## Production Deployment

1. Update `.env` with production settings
2. Set `APP_ENV=production` and `APP_DEBUG=false`
3. Update `APP_URL` to your domain
4. Start containers: `docker compose up -d --build`
5. Set up SSL certificates
6. Access at your domain

## Security Notes

- Change default database passwords
- Use strong passwords for MySQL root
- Never commit `.env` file
- Regularly update Docker images
- Review backup retention policy
- Keep SSL certificates renewed
