# IoT Monitoring Dashboard - Setup & Deployment Guide

## ✅ Project Status

### Features Implemented
- ✅ Laravel 11 with Blade templating
- ✅ Glassmorphism UI with Tailwind CSS
- ✅ Authentication (Login/Register/Logout)
- ✅ Role-Based Access Control (Admin/Operator/Viewer)
- ✅ Complete CRUD for Devices, Sensors, Relays
- ✅ Real-time Alert System with Resolution Workflow
- ✅ Activity Logging with Filtering
- ✅ Real-time Chart.js Integration
- ✅ API Endpoints for IoT Devices (ESP32)
- ✅ Query Optimization (Eager Loading, Indexing)
- ✅ Error Handling (Custom Error Pages)
- ✅ API Security (Throttling, Token Verification)
- ✅ Toast Notification System

---

## 🚀 Quick Start

### Prerequisites
- PHP 8.2+
- Composer
- Node.js & NPM
- MySQL 5.7+
- XAMPP or similar server

### Installation Steps

```bash
# 1. Install PHP Dependencies
composer install

# 2. Create .env file
cp .env.example .env

# 3. Generate Application Key
php artisan key:generate

# 4. Update .env with Database Details
# Update: DB_HOST, DB_NAME, DB_USER, DB_PASSWORD

# 5. Run Migrations with Indexes
php artisan migrate

# 6. Seed Database with Dummy Data
php artisan db:seed

# 7. Install Frontend Dependencies
npm install

# 8. Build Frontend Assets
npm run build
# OR for development with hot reload:
npm run dev

# 9. Clear All Caches
php artisan optimize:clear

# 10. Start Development Server
php artisan serve
```

The application will be available at: **http://127.0.0.1:8000**

---

## 🔐 Demo Credentials

### Admin Account
- **Email**: `admin@iot.com`
- **Password**: `password`
- **Role**: Full system access

### Operator Account
- **Email**: `operator@iot.com`
- **Password**: `password`
- **Role**: Can control relays and monitor

### Viewer Account
- **Email**: `viewer@iot.com`
- **Password**: `password`
- **Role**: View-only access

---

## 📊 Database Schema

### Core Tables
- **users** - User accounts with roles
- **devices** - IoT devices (ESP32, Arduino, etc.)
- **sensors** - Sensor configurations
- **sensor_readings** - Time-series data (2000+ records from seeding)
- **relays** - Control relays/switches
- **relay_logs** - Relay action history
- **alerts** - Alert notifications with severity levels
- **activity_logs** - System activity tracking

### Indexes Added for Performance
- `devices.device_code`
- `sensors.device_id`, `sensors.sensor_type`
- `sensor_readings.sensor_id`, `sensor_readings.recorded_at`
- `alerts.sensor_id`, `alerts.is_resolved`, `alerts.is_read`
- `relays.device_id`
- `relay_logs.relay_id`, `relay_logs.action_time`
- `activity_logs.user_id`, `activity_logs.activity_time`, `activity_logs.activity`

---

## 🛣️ Routes Overview

### Dashboard & Main
- `GET /` → Welcome page
- `GET /dashboard` → Main dashboard with real-time stats

### Device Management
- `GET /devices` → Device list
- `POST /devices` → Create device
- `PUT /devices/{id}` → Update device
- `DELETE /devices/{id}` → Delete device

### Sensor Monitoring
- `GET /sensors` → Sensor list with filters
- `GET /sensors/create` → Create sensor form
- `POST /sensors` → Store sensor
- `GET /sensors/{id}` → Sensor details with chart
- `GET /sensors/{id}/edit` → Edit sensor form
- `PUT /sensors/{id}` → Update sensor
- `DELETE /sensors/{id}` → Delete sensor

### Relay Control
- `GET /relay-control` → Relay management
- `POST /relay/toggle/{id}` → Toggle relay (AJAX)

### Alerts
- `GET /alerts` → Alert list with filters
- `GET /alerts/{id}` → Alert details
- `POST /alerts/{id}/read` → Mark as read
- `POST /alerts/{id}/resolve` → Resolve alert
- `POST /alerts/{id}/reopen` → Reopen alert
- `POST /alerts/mark-all-read` → Mark all as read

### Activity Logs
- `GET /activity-logs` → Activity history with filters

### API Endpoints (For IoT Devices)

#### Chart Data
- `GET /api/chart-data/{sensor_id}` → Get chart data (requires auth)
- `GET /api/chart-data-multiple?sensors=1,2,3` → Multiple sensors
- `GET /api/sensor-stats/{sensor_id}` → Sensor statistics

#### IoT Device Data (requires device token)
- `POST /api/sensor-data` → Submit sensor reading
- `GET /api/relay-status/{device_code}/{relay_name}` → Check relay status
- `POST /api/relay-control` → Control relay from device

---

## 🔒 Security Features

### Authentication & Authorization
- Laravel Breeze authentication
- Role-based access control (RBAC)
- Middleware-based permission checks
- User can only access their own data

### API Security
- Device token verification
- Rate limiting (60 requests/minute)
- CORS-enabled for IoT devices
- Request validation

### Data Protection
- CSRF protection on all POST/PUT/DELETE
- Mass assignment protection
- SQL injection prevention (Eloquent ORM)
- XSS protection (Blade escaping)

---

## ⚡ Performance Optimizations

### Database
- Indexed foreign keys and frequently queried columns
- Eager loading with `with()` to prevent N+1 queries
- Pagination (20-25 items per page)
- Cached `latestOfMany()` relationships

### Queries
- Controllers use eager loading:
  ```php
  Sensor::with('device', 'latestReading')->get()
  Device::with('sensors', 'relays')->paginate()
  ```

### Frontend
- Minified CSS/JS
- Image optimization (Tailwind)
- Lazy loading for components
- Event-driven architecture (Alpine.js)

---

## 📱 API Examples

### Send Sensor Data (ESP32)

```bash
curl -X POST http://127.0.0.1:8000/api/sensor-data \
  -H "Content-Type: application/json" \
  -d '{
    "device_code": "ESP32-001",
    "sensor_name": "temp_01",
    "value": 28.5,
    "unit": "°C",
    "api_token": "your_device_token_here"
  }'
```

### Get Chart Data

```bash
curl http://127.0.0.1:8000/api/chart-data/1 \
  -H "Authorization: Bearer your_user_token"
```

### Toggle Relay

```bash
curl -X POST http://127.0.0.1:8000/api/relay-control \
  -H "Content-Type: application/json" \
  -d '{
    "device_code": "ESP32-001",
    "relay_name": "Lampu Server Room",
    "action": "on",
    "api_token": "your_device_token"
  }'
```

---

## 🧪 Testing

### Run Tests
```bash
# All tests
php artisan test

# Feature tests only
php artisan test --filter=Feature

# Unit tests only
php artisan test --filter=Unit

# With coverage
php artisan test --coverage
```

---

## 📦 Production Deployment

### Pre-deployment Checklist
```bash
# 1. Update .env for production
cp .env.production .env

# 2. Generate key
php artisan key:generate

# 3. Run migrations
php artisan migrate --force

# 4. Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 5. Build assets
npm run build

# 6. Set correct permissions
chmod -R 775 storage bootstrap/cache

# 7. Start queue worker (if using queues)
php artisan queue:work

# 8. Setup scheduler (add to crontab)
* * * * * php /path/to/artisan schedule:run >> /dev/null 2>&1
```

### Environment Variables (.env)
```env
APP_NAME=IoT-Dashboard
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=your-host
DB_PORT=3306
DB_DATABASE=iot_monitoring
DB_USERNAME=root
DB_PASSWORD=your-password

CACHE_DRIVER=redis
QUEUE_CONNECTION=redis
SESSION_DRIVER=cookie
```

---

## 🔧 Maintenance

### Regular Tasks

```bash
# Clear outdated sensor readings (keep last 90 days)
php artisan command:prune-sensor-readings

# Clear old logs
php artisan command:prune-logs

# Optimize database
php artisan optimize:clear
php artisan cache:clear

# Backup database
mysqldump -u root -p iot_monitoring > backup_$(date +%Y%m%d).sql
```

### Monitoring

- Check `/storage/logs/laravel.log` for errors
- Monitor database size with:
  ```bash
  SELECT table_name, ROUND(((data_length + index_length) / 1024 / 1024), 2) AS size_mb
  FROM information_schema.tables
  WHERE table_schema = 'iot_monitoring';
  ```

---

## 📝 Project Structure

```
app/
  ├── Http/
  │   ├── Controllers/     # All controllers
  │   ├── Middleware/      # Custom middleware (RBAC, API security)
  │   └── Requests/        # Form request validation
  │
  └── Models/              # Eloquent models with relationships
  
database/
  ├── migrations/          # Database migrations
  ├── seeders/            # DatabaseSeeder with dummy data
  └── factories/          # Model factories for testing

resources/
  ├── views/
  │   ├── components/     # Reusable Blade components
  │   ├── devices/        # Device CRUD views
  │   ├── sensors/        # Sensor CRUD views
  │   ├── alerts/         # Alert views
  │   ├── errors/         # Error pages (403, 404, 500)
  │   └── layouts/        # Layout templates
  │
  ├── css/               # Tailwind CSS
  └── js/                # Alpine.js, frontend logic

routes/
  ├── web.php            # Web routes with auth middleware
  └── api.php            # API routes (if separate)

public/
  ├── build/             # Compiled assets
  └── index.php          # Entry point
```

---

## 🐛 Troubleshooting

### Issue: "Class not found" errors
**Solution**: Clear caches and rebuild
```bash
php artisan optimize:clear
composer dump-autoload
```

### Issue: Database migrations fail
**Solution**: Check migrations order and dependencies
```bash
php artisan migrate:refresh --seed
```

### Issue: CORS errors from ESP32
**Solution**: Update `config/cors.php`
```php
'allowed_origins' => ['http://localhost:8000', 'http://192.168.1.100'],
'allowed_methods' => ['*'],
'allowed_headers' => ['*'],
```

### Issue: Chart not updating
**Solution**: Check API endpoint response
```bash
curl http://127.0.0.1:8000/api/chart-data/1 -H "Authorization: Bearer token"
```

---

## 📚 Documentation Links

- [Laravel Documentation](https://laravel.com/docs)
- [Alpine.js Documentation](https://alpinejs.dev)
- [Tailwind CSS Documentation](https://tailwindcss.com)
- [Chart.js Documentation](https://www.chartjs.org)

---

## 📧 Support

For issues or questions:
1. Check `/storage/logs/laravel.log`
2. Review routes with `php artisan route:list`
3. Test API with Postman collection
4. Check database with phpMyAdmin

---

**Last Updated**: 2026-05-25  
**Version**: 1.0.0  
**Laravel Version**: 11.x
