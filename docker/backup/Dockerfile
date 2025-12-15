FROM alpine:latest

# Install mysql client, cron, and gzip
RUN apk add --no-cache \
    mysql-client \
    dcron \
    gzip \
    bash

# Copy backup script
COPY backup.sh /backup.sh
RUN chmod +x /backup.sh

# Create log file and backup directory
RUN touch /var/log/cron.log && mkdir -p /backups

# Install crontab entry (runs every 6 hours)
# Alpine's dcron uses crontab format, install directly
RUN echo "0 */6 * * * /backup.sh >> /var/log/cron.log 2>&1" | crontab -

# Start cron service in foreground
CMD crond -f -l 2
