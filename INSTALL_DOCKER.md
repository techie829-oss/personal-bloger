# Docker Installation Guide

This guide helps you install Docker and Docker Compose on your Linux server.

## Quick Installation (Recommended)

### Step 1: Install Docker

```bash
# Update package index
apt-get update

# Install prerequisites
apt-get install -y ca-certificates curl gnupg lsb-release

# Add Docker's official GPG key
install -m 0755 -d /etc/apt/keyrings
curl -fsSL https://download.docker.com/linux/ubuntu/gpg | gpg --dearmor -o /etc/apt/keyrings/docker.gpg
chmod a+r /etc/apt/keyrings/docker.gpg

# Set up the repository
echo \
  "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.gpg] https://download.docker.com/linux/ubuntu \
  $(lsb_release -cs) stable" | tee /etc/apt/sources.list.d/docker.list > /dev/null

# Install Docker Engine
apt-get update
apt-get install -y docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin
```

### Step 2: Verify Installation

```bash
# Check Docker version
docker --version

# Check Docker Compose version
docker compose version

# Start Docker service
systemctl start docker
systemctl enable docker

# Verify Docker is running
docker ps
```

## Alternative: Install Docker Compose Standalone (Older Method)

If you prefer the standalone `docker-compose` command (not `docker compose`):

```bash
# Download Docker Compose
curl -L "https://github.com/docker/compose/releases/latest/download/docker-compose-$(uname -s)-$(uname -m)" -o /usr/local/bin/docker-compose

# Make it executable
chmod +x /usr/local/bin/docker-compose

# Verify installation
docker-compose --version
```

## Note: Command Differences

- **New Docker Compose Plugin**: `docker compose` (with space)
- **Old Docker Compose Standalone**: `docker-compose` (with hyphen)

Our project works with both! If you install the Docker Compose plugin (recommended), use:
```bash
docker compose up -d --build
```

If you install standalone docker-compose, use:
```bash
docker-compose up -d --build
```

## Troubleshooting

### Permission Denied

If you get "permission denied" errors, add your user to the docker group:

```bash
# Add current user to docker group
usermod -aG docker $USER

# Or if running as root, create a non-root user
# useradd -m -s /bin/bash dockeruser
# usermod -aG docker dockeruser

# Log out and log back in for changes to take effect
```

### Check Docker Service Status

```bash
# Check if Docker is running
systemctl status docker

# Start Docker if not running
systemctl start docker

# Enable Docker to start on boot
systemctl enable docker
```

### Verify Docker Compose Plugin

```bash
# Check if plugin is installed
docker compose version

# If not installed, install it
apt-get install -y docker-compose-plugin
```

