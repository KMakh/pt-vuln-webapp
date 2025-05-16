#!/bin/bash
set -e

# Wait for the database to be ready
echo "Waiting for MySQL to start..."
while ! mysqladmin ping -h"$MYSQL_HOST" --silent; do
    sleep 1
done
echo "MySQL is up and running!"

# Run database setup script
echo "Running database setup script..."
php /var/www/html/setup_database.php

# Start Apache in foreground
echo "Starting Apache..."
apache2-foreground
