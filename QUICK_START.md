# Quick Start Guide

Since Docker is already installed on your server, you can get started immediately!

## Quick Commands

### Check Your Docker Setup

```bash
# Check if you have Docker Compose plugin (newer)
docker compose version

# OR check if you have docker-compose standalone (older)
docker-compose --version
```

### Start Your Application

**If you have Docker Compose plugin:**
```bash
docker compose up -d --build
```

**If you have docker-compose standalone:**
```bash
docker-compose up -d --build
```

**That's it!** The automated setup script will handle everything:
- Install dependencies
- Generate application key
- Set permissions
- Run migrations
- Seed database
- Build assets

### Check Status

```bash
# Using plugin
docker compose ps

# Using standalone
docker-compose ps
```

### View Logs

```bash
# Using plugin
docker compose logs -f

# Using standalone
docker-compose logs -f
```

### Stop Application

```bash
# Using plugin
docker compose down

# Using standalone
docker-compose down
```

## Important Notes

1. **Both commands work!** Use `docker compose` (space) OR `docker-compose` (hyphen) - whichever is installed
2. **Automated setup** runs on first start - no manual commands needed
3. **All services** (MySQL, Nginx, phpMyAdmin, Backup) start together
4. **Access at**: `http://localhost` or `https://antecht.com` (after SSL setup)

For detailed documentation, see [DOCKER.md](DOCKER.md)

