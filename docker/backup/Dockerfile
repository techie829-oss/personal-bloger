FROM mysql:8.0

# Install cron and gzip
RUN apt-get update && apt-get install -y \
    cron \
    gzip \
    && rm -rf /var/lib/apt/lists/*

# Copy backup script
COPY backup.sh /backup.sh
RUN chmod +x /backup.sh

# Copy crontab
COPY crontab /etc/cron.d/backup-cron
RUN chmod 0644 /etc/cron.d/backup-cron

# Create log file
RUN touch /var/log/cron.log

# Start cron service
CMD cron && tail -f /var/log/cron.log

