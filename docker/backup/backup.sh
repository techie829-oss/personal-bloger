#!/bin/bash

# Database backup script for Laravel Personal Blog
# This script creates a timestamped SQL dump of the MySQL database

# Configuration
MYSQL_HOST=${MYSQL_HOST:-mysql}
MYSQL_DATABASE=${MYSQL_DATABASE:-personal_blog}
MYSQL_USER=${MYSQL_USER:-laravel}
MYSQL_PASSWORD=${MYSQL_PASSWORD:-password}
BACKUP_DIR="/backups"
TIMESTAMP=$(date +"%Y%m%d_%H%M%S")
BACKUP_FILE="${BACKUP_DIR}/${MYSQL_DATABASE}_${TIMESTAMP}.sql.gz"
KEEP_DAYS=7  # Keep backups for 7 days

# Create backup directory if it doesn't exist
mkdir -p ${BACKUP_DIR}

# Create backup
echo "Starting backup: ${TIMESTAMP}"
mysqldump -h ${MYSQL_HOST} \
          -u ${MYSQL_USER} \
          -p${MYSQL_PASSWORD} \
          --single-transaction \
          --routines \
          --triggers \
          ${MYSQL_DATABASE} | gzip > ${BACKUP_FILE}

# Check if backup was successful
if [ $? -eq 0 ]; then
    echo "Backup completed successfully: ${BACKUP_FILE}"

    # Get file size
    FILE_SIZE=$(du -h ${BACKUP_FILE} | cut -f1)
    echo "Backup size: ${FILE_SIZE}"

    # Remove old backups (older than KEEP_DAYS days)
    echo "Cleaning up old backups (older than ${KEEP_DAYS} days)..."
    find ${BACKUP_DIR} -name "${MYSQL_DATABASE}_*.sql.gz" -type f -mtime +${KEEP_DAYS} -delete
    echo "Cleanup completed"
else
    echo "Backup failed!"
    exit 1
fi

