# Deployment & Production Readiness Checklist

## Pre-Production Checklist

### ✅ Code Quality
- [ ] All features implemented and tested
- [ ] Code follows Laravel best practices
- [ ] No debug code or console.log() statements
- [ ] Error handling is comprehensive
- [ ] Security vulnerabilities checked

### ✅ Database
- [ ] All migrations created
- [ ] Indexes added for performance
- [ ] Foreign keys properly configured
- [ ] Database backed up
- [ ] Test data loaded successfully

### ✅ Configuration
- [ ] .env properly configured for production
- [ ] APP_DEBUG=false
- [ ] APP_ENV=production
- [ ] Application key generated
- [ ] Database credentials secure

### ✅ Security
- [ ] HTTPS enabled on production
- [ ] CORS properly configured
- [ ] Rate limiting enabled
- [ ] API tokens rotated
- [ ] Dependencies updated to latest

### ✅ Testing
- [ ] Unit tests pass
- [ ] Feature tests pass
- [ ] API endpoints tested
- [ ] Manual testing completed
- [ ] Edge cases handled

### ✅ Performance
- [ ] Routes cached
- [ ] Configuration cached
- [ ] Views compiled
- [ ] Assets minified
- [ ] Database queries optimized

---

## Production Setup (Linux/VPS)

### Step 1: Server Preparation
```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install PHP and dependencies
sudo apt install -y php8.2 php8.2-mysql php8.2-cli php8.2-common \
  php8.2-gd php8.2-xml php8.2-curl composer

# Install MySQL
sudo apt install -y mysql-server

# Install Nginx (optional, instead of Apache)
sudo apt install -y nginx
```

### Step 2: Project Setup
```bash
# Clone repository
cd /var/www
git clone your-repo-url iot-dashboard
cd iot-dashboard

# Set permissions
sudo chown -R www-data:www-data .
chmod -R 755 .
chmod -R 775 storage bootstrap/cache

# Install dependencies
composer install --no-dev --optimize-autoloader

# Setup environment
cp .env.example .env
php artisan key:generate

# Configure database in .env
nano .env
```

### Step 3: Database Setup
```bash
# Create database
mysql -u root -p <<EOF
CREATE DATABASE iot_monitoring CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
GRANT ALL PRIVILEGES ON iot_monitoring.* TO 'iot_user'@'localhost' IDENTIFIED BY 'secure_password';
FLUSH PRIVILEGES;
EOF

# Run migrations
php artisan migrate --force

# Seed data (if needed)
php artisan db:seed --force
```

### Step 4: Web Server Configuration

#### Nginx Configuration
```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /var/www/iot-dashboard/public;

    index index.php index.html index.htm;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.ht {
        deny all;
    }

    client_max_body_size 100M;
}
```

### Step 5: SSL Certificate (Let's Encrypt)
```bash
sudo apt install -y certbot python3-certbot-nginx

# Generate certificate
sudo certbot certonly --nginx -d your-domain.com

# Auto-renewal
sudo certbot renew --dry-run
```

### Step 6: Cache & Optimization
```bash
# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Start queue worker (if using queues)
php artisan queue:work --daemon

# Setup scheduler in crontab
crontab -e
# Add: * * * * * cd /var/www/iot-dashboard && php artisan schedule:run >> /dev/null 2>&1
```

### Step 7: Monitoring & Logging
```bash
# Check logs
tail -f storage/logs/laravel.log

# Monitor database
mysql -u iot_user -p iot_monitoring
SELECT table_name, ROUND(((data_length + index_length) / 1024 / 1024), 2) AS size_mb FROM information_schema.tables WHERE table_schema = 'iot_monitoring' ORDER BY size_mb DESC;
```

---

## Docker Deployment

### Dockerfile
```dockerfile
FROM php:8.2-fpm

WORKDIR /app

# Install dependencies
RUN apt-get update && apt-get install -y \
    mysql-client \
    libpq-dev \
    libmcrypt-dev \
    && docker-php-ext-install pdo_mysql

# Copy project
COPY . .

# Install Composer dependencies
RUN composer install

# Set permissions
RUN chown -R www-data:www-data /app

EXPOSE 9000

CMD ["php-fpm"]
```

### docker-compose.yml
```yaml
version: '3.8'

services:
  app:
    build: .
    container_name: iot_app
    volumes:
      - .:/app
    depends_on:
      - db

  db:
    image: mysql:8.0
    container_name: iot_db
    environment:
      MYSQL_DATABASE: iot_monitoring
      MYSQL_ROOT_PASSWORD: password
    volumes:
      - db_data:/var/lib/mysql
    ports:
      - "3306:3306"

  nginx:
    image: nginx:alpine
    container_name: iot_nginx
    volumes:
      - ./nginx.conf:/etc/nginx/nginx.conf
      - .:/app
    ports:
      - "80:80"
    depends_on:
      - app

volumes:
  db_data:
```

### Deployment
```bash
docker-compose up -d
docker-compose exec app php artisan migrate --force
docker-compose exec app php artisan db:seed --force
```

---

## Backup Strategy

### Database Backups
```bash
#!/bin/bash
# backup.sh

BACKUP_DIR="/backups/iot-dashboard"
DATE=$(date +"%Y%m%d_%H%M%S")
DB_NAME="iot_monitoring"
DB_USER="iot_user"

mkdir -p $BACKUP_DIR

# Backup database
mysqldump -u $DB_USER -p$DB_PASSWORD $DB_NAME | gzip > $BACKUP_DIR/db_$DATE.sql.gz

# Keep only last 7 days
find $BACKUP_DIR -name "db_*.sql.gz" -mtime +7 -delete

echo "Backup completed: $BACKUP_DIR/db_$DATE.sql.gz"
```

### Cron Job
```bash
# Add to crontab (runs daily at 2 AM)
0 2 * * * /var/www/iot-dashboard/backup.sh
```

---

## Monitoring & Maintenance

### Application Health Check
```bash
#!/bin/bash
# health-check.sh

curl -f http://localhost/api/health || systemctl restart php-fpm
ps aux | grep "queue:work" || php artisan queue:work &
```

### Database Optimization
```bash
# Run monthly optimization
php artisan command:optimize-database

# Check table sizes
php artisan command:check-table-sizes
```

### Log Rotation
```bash
# /etc/logrotate.d/laravel

/var/www/iot-dashboard/storage/logs/*.log {
    daily
    rotate 7
    compress
    delaycompress
    notifempty
    create 0644 www-data www-data
    sharedscripts
    postrotate
        systemctl reload php-fpm > /dev/null 2>&1 || true
    endscript
}
```

---

## Scaling Strategies

### 1. Load Balancing
Use Nginx as reverse proxy:
```nginx
upstream backend {
    server app1.local:8000;
    server app2.local:8000;
    server app3.local:8000;
}

server {
    listen 80;
    location / {
        proxy_pass http://backend;
    }
}
```

### 2. Caching Layer (Redis)
```php
// Update .env
CACHE_DRIVER=redis
QUEUE_CONNECTION=redis

// Use in code
cache()->remember('sensors', 3600, function() {
    return Sensor::with('device')->get();
});
```

### 3. Database Replication
- Set up master-slave MySQL replication
- Route read queries to slave
- Route write queries to master

### 4. Content Delivery Network (CDN)
```php
// Update .env
CDN_URL=https://cdn.your-domain.com

// In Blade views
<img src="{{ url('/images/logo.png') }}" />
```

---

## Troubleshooting Production Issues

### Issue: "Disk full" errors
```bash
# Check disk usage
df -h

# Find large files
find / -type f -size +100M -exec ls -lh {} \;

# Clear cache
php artisan cache:clear
php artisan optimize:clear
```

### Issue: High database usage
```bash
# Check running queries
mysql> SHOW PROCESSLIST;

# Kill long-running query
mysql> KILL process_id;

# Check table sizes
mysql> SELECT table_name, ROUND(((data_length + index_length) / 1024 / 1024), 2) FROM information_schema.tables WHERE table_schema = 'iot_monitoring';
```

### Issue: Memory leak in queue workers
```bash
# Restart queue workers regularly
# Add to crontab: */6 * * * * pkill -9 queue:work; nohup php /var/www/iot-dashboard/artisan queue:work &
```

### Issue: Slow API responses
```bash
# Enable query logging
'debug' => env('APP_DEBUG', false),
'log' => env('DB_LOG_QUERIES', false),

# Check slow queries
mysql> SET GLOBAL slow_query_log = 'ON';
mysql> SET GLOBAL long_query_time = 2;
```

---

## Disaster Recovery Plan

### 1. Data Loss
```bash
# Restore from backup
mysql iot_monitoring < backup_latest.sql

# Restore application files
git reset --hard origin/main
```

### 2. Server Failure
```bash
# Have latest backup
# Have backup server ready with same configuration
# Use automated failover system
```

### 3. Security Breach
```bash
# 1. Rotate all API tokens
php artisan command:rotate-tokens

# 2. Reset admin passwords
php artisan tinker
User::find(1)->update(['password' => Hash::make('new_password')])

# 3. Review audit logs
# 4. Update security patches
```

---

**Last Updated**: 2026-05-25
**Version**: 1.0.0
