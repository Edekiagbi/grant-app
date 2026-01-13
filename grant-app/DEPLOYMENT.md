# Grant Application System - Production Deployment Guide

## Overview
Complete Laravel-based grant application management system with user roles, application tracking, admin panel, and email notifications.

## Requirements
- PHP 8.3+
- MySQL 8.0+
- Redis (for queues and cache)
- Composer
- Node.js/NPM (for frontend assets)
- Web server (Nginx/Apache)

## Quick Deployment Steps

### 1. Server Setup
```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install required packages
sudo apt install -y nginx mysql-server redis-server supervisor php-fpm php-mysql php-redis php-mbstring

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Clone repository
git clone https://github.com/your-repo/grant-app.git /var/www/grant-app
cd /var/www/grant-app

# Install dependencies
composer install --no-dev --optimize-autoloader
npm install && npm run build
```

### 2. Environment Configuration
```bash
# Copy production environment file
cp .env.production .env

# Generate application key
php artisan key:generate

# Edit .env with production values:
# - Database credentials
# - Mail settings
# - Redis configuration
# - Security settings
```

### 3. Database Setup
```bash
# Create database and user
mysql -u root -p
CREATE DATABASE grant_app_production;
CREATE USER 'grant_app_user'@'localhost' IDENTIFIED BY 'secure_password';
GRANT ALL PRIVILEGES ON grant_app_production.* TO 'grant_app_user'@'localhost';
FLUSH PRIVILEGES;

# Run migrations
php artisan migrate --force
```

### 4. File Permissions
```bash
# Set proper ownership
sudo chown -R www-data:www-data /var/www/grant-app

# Set proper permissions
sudo find /var/www/grant-app -type f -exec chmod 644 {} \;
sudo find /var/www/grant-app -type d -exec chmod 755 {} \;
sudo chmod -R 755 /var/www/grant-app/storage
sudo chmod -R 755 /var/www/grant-app/bootstrap/cache
```

### 5. Queue Workers Setup
```bash
# Make scripts executable
chmod +x deploy/start-queue-workers.sh
chmod +x deploy/grant-app.conf

# Copy supervisor config
sudo cp deploy/grant-app.conf /etc/supervisor/conf.d/

# Update supervisor and start workers
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start grant-app-*

# Alternative: Use systemd
sudo cp deploy/grant-app-queue.service /etc/systemd/system/
sudo systemctl daemon-reload
sudo systemctl enable grant-app-queue
sudo systemctl start grant-app-queue
```

### 6. Web Server Configuration (Nginx)
```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /var/www/grant-app/public;
    index index.php;

    # Security headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header Referrer-Policy "strict-origin-when-cross-origin" always;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }

    # Block access to sensitive files
    location ~ /\. {
        deny all;
    }
}
```

### 7. SSL Setup (Let's Encrypt)
```bash
# Install Certbot
sudo apt install -y certbot python3-certbot-nginx

# Obtain SSL certificate
sudo certbot --nginx -d yourdomain.com

# Auto-renewal
echo "0 12 * * * root certbot renew --quiet && systemctl reload nginx" | sudo crontab -
```

### 8. Final Steps
```bash
# Optimize for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Clear development cache
php artisan cache:clear

# Start queue workers
./deploy/start-queue-workers.sh

# Set up cron jobs
# Laravel schedule
* * * * * * www-data cd /var/www/grant-app && php artisan schedule:run

# Backup database
0 2 * * * * /usr/bin/mysqldump -u backup_user -p'backup_pass' grant_app_production | gzip > /backups/grant_app_$(date +\%Y\%m\%d).sql.gz
```

## Monitoring & Maintenance

### Health Checks
```bash
# Laravel health endpoint
curl -f https://yourdomain.com/up || echo "Application is down!"

# Queue status
php artisan queue:monitor

# Cache status
php artisan cache:status
```

### Log Management
```bash
# Application logs
tail -f storage/logs/laravel.log

# Queue worker logs
tail -f /var/log/supervisor/grant-app-*.log

# Nginx logs
tail -f /var/log/nginx/error.log
```

## Performance Optimization

### Caching Strategy
- Redis for application cache
- Redis for sessions
- OpCache for PHP bytecode
- Nginx fastcgi_cache for static assets

### Database Optimization
- MySQL query cache enabled
- Proper indexes created
- Connection pooling configured
- Read replica for scaling

### CDN Recommendations
- Use CloudFlare for static assets
- Deploy to multiple regions
- Enable Brotli compression

## Security Checklist

✅ Environment variables configured
✅ Application key generated
✅ Debug mode disabled in production
✅ HTTPS enforced
✅ Security headers configured
✅ File permissions set correctly
✅ Database access restricted
✅ Rate limiting implemented
✅ CSRF protection enabled
✅ Input validation implemented
✅ SQL injection prevention
✅ XSS prevention headers
✅ Sensitive files blocked

## Troubleshooting

### Common Issues

**Queue Workers Not Running**
```bash
# Check supervisor status
sudo supervisorctl status

# Restart workers
sudo supervisorctl restart grant-app-*
```

**502 Gateway Error**
```bash
# Check PHP-FPM status
sudo systemctl status php8.3-fpm

# Check Nginx configuration
sudo nginx -t

# Check file permissions
ls -la /var/www/grant-app/storage
```

**Database Connection Issues**
```bash
# Test connection
php artisan tinker
>>> DB::connection()->getPdo()

# Check credentials
php artisan config:cache
php artisan migrate:status
```

## Backup Strategy

### Automated Backups
- Daily database backups
- Weekly file system backups
- Configuration backups
- Store backups off-site
- Test restoration process

### Recovery Plan
1. Database restoration from latest backup
2. File system restoration if needed
3. Queue worker restart
4. Cache clearing
5. Health verification

## Scaling Considerations

### Horizontal Scaling
- Load balancer with multiple app servers
- Redis cluster for cache/queues
- Database read replicas
- CDN for static assets

### Vertical Scaling
- Increase PHP memory limit
- Optimize database connections
- Increase worker processes
- Enable OPcache if not already

## Support

### Log Locations
- Application: `storage/logs/laravel.log`
- Queue: `/var/log/supervisor/`
- Web Server: `/var/log/nginx/`
- System: `/var/log/syslog`

### Performance Metrics
- Response time monitoring
- Database query analysis
- Memory usage tracking
- Queue processing time
- Error rate monitoring

---

This deployment guide ensures a secure, performant, and maintainable production environment for the Grant Application System.