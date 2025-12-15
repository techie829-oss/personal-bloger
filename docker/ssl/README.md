# SSL Certificate Setup for antecht.com

This guide explains how to set up SSL certificates using Let's Encrypt for the antecht.com domain.

## Prerequisites

1. Domain `antecht.com` must point to your server's IP address
2. Ports 80 and 443 must be open and accessible from the internet
3. Email address for certificate notifications (optional but recommended)

## Initial Certificate Setup

### Step 1: Update Email (Optional)

Edit `docker/ssl/init-letsencrypt.sh` and set your email:
```bash
EMAIL="your-email@example.com"
```

### Step 2: Run Initial Setup

Make the script executable and run it:
```bash
chmod +x docker/ssl/init-letsencrypt.sh
./docker/ssl/init-letsencrypt.sh
```

This script will:
1. Create dummy certificates (so nginx can start)
2. Start nginx
3. Request real certificates from Let's Encrypt
4. Reload nginx with real certificates

### Step 3: Verify

Visit `https://antecht.com` in your browser. You should see a valid SSL certificate.

## Automatic Certificate Renewal

Certificates are automatically renewed by the `certbot` service in docker-compose.yml, which runs renewal checks every 12 hours. Let's Encrypt certificates are valid for 90 days, so this ensures they're always renewed well before expiration.

## Manual Certificate Renewal

If you need to manually renew certificates:

```bash
docker-compose run --rm certbot renew
docker-compose exec nginx nginx -s reload
```

## Testing with Staging

To test the setup without hitting Let's Encrypt rate limits, set `STAGING=1` in `init-letsencrypt.sh` before running it.

## Troubleshooting

### Certificate generation fails

1. Ensure domain DNS points to your server:
   ```bash
   dig antecht.com
   ```

2. Ensure ports 80 and 443 are accessible:
   ```bash
   curl -I http://antecht.com/.well-known/acme-challenge/test
   ```

3. Check certbot logs:
   ```bash
   docker-compose logs certbot
   ```

### Nginx fails to start

If nginx fails to start, it might be because certificates don't exist yet. The init script handles this by creating dummy certificates first.

### Renewal failures

Check the renewal logs:
```bash
docker-compose logs certbot
```

You can also test renewal manually:
```bash
docker-compose run --rm certbot renew --dry-run
```

