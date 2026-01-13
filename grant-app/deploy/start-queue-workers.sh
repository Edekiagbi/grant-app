#!/bin/bash

# Grant Application System - Queue Worker Setup Script
# ===============================================================

# Stop existing workers
pkill -f "php artisan queue:work"

# Start queue workers for different queues
nohup php artisan queue:work --queue=default --sleep=3 --tries=3 --max-time=3600 &
nohup php artisan queue:work --queue=emails --sleep=3 --tries=3 --max-time=3600 &
nohup php artisan queue:work --queue=notifications --sleep=3 --tries=3 --max-time=3600 &

# Start supervisor process if available
if command -v supervisord; then
    supervisord -c /etc/supervisor/conf.d/grant-app.conf
fi

echo "Queue workers started successfully!"