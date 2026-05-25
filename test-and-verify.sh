#!/bin/bash

# IoT Monitoring Dashboard - Testing Script
# Run all tests and verification checks
# Usage: bash test-and-verify.sh

echo "=================================================="
echo "IoT Monitoring Dashboard - Testing & Verification"
echo "=================================================="
echo ""

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Test counters
TESTS_PASSED=0
TESTS_FAILED=0

# Function to print test result
print_result() {
    if [ $1 -eq 0 ]; then
        echo -e "${GREEN}✓ $2${NC}"
        ((TESTS_PASSED++))
    else
        echo -e "${RED}✗ $2${NC}"
        ((TESTS_FAILED++))
    fi
}

# ============================================================
# 1. ENVIRONMENT & CONFIGURATION CHECKS
# ============================================================
echo "1️⃣ Environment & Configuration Checks"
echo "---"

# Check if .env exists
if [ -f ".env" ]; then
    print_result 0 ".env file exists"
else
    print_result 1 ".env file exists"
    echo "   → Run: cp .env.example .env"
fi

# Check if APP_KEY is set
if grep -q "APP_KEY=" .env | grep -q "base64:"; then
    print_result 0 "APP_KEY is configured"
else
    print_result 1 "APP_KEY is configured"
    echo "   → Run: php artisan key:generate"
fi

# Check database configuration
if grep -q "DB_DATABASE=" .env; then
    print_result 0 "Database configuration exists"
else
    print_result 1 "Database configuration exists"
fi

echo ""

# ============================================================
# 2. DIRECTORY & FILE CHECKS
# ============================================================
echo "2️⃣ Directory & File Checks"
echo "---"

# Check essential directories
required_dirs=(
    "app/Http/Controllers"
    "app/Http/Middleware"
    "app/Models"
    "resources/views"
    "database/migrations"
    "database/seeders"
    "storage/logs"
)

for dir in "${required_dirs[@]}"; do
    if [ -d "$dir" ]; then
        print_result 0 "Directory exists: $dir"
    else
        print_result 1 "Directory exists: $dir"
    fi
done

# Check essential files
required_files=(
    "artisan"
    "composer.json"
    "app/Http/Controllers/DashboardController.php"
    "app/Http/Controllers/AlertController.php"
    "app/Http/Controllers/SensorController.php"
    "app/Http/Controllers/Api/ChartController.php"
    "app/Http/Middleware/CheckRole.php"
    "app/Http/Middleware/VerifyDeviceToken.php"
    "resources/views/alerts/index.blade.php"
    "resources/views/activity-logs/index.blade.php"
    "database/migrations/2026_05_25_090000_add_database_indexes.php"
)

for file in "${required_files[@]}"; do
    if [ -f "$file" ]; then
        print_result 0 "File exists: $file"
    else
        print_result 1 "File exists: $file"
    fi
done

echo ""

# ============================================================
# 3. PHP & DEPENDENCIES CHECK
# ============================================================
echo "3️⃣ PHP & Dependencies Check"
echo "---"

# Check PHP version
if command -v php &> /dev/null; then
    php_version=$(php -v | grep -oP '(?<=PHP\s)\d+\.\d+')
    print_result 0 "PHP installed (v$php_version)"
else
    print_result 1 "PHP installed"
fi

# Check Composer
if command -v composer &> /dev/null; then
    print_result 0 "Composer installed"
else
    print_result 1 "Composer installed"
fi

# Check if vendor directory exists
if [ -d "vendor" ]; then
    print_result 0 "Composer dependencies installed"
else
    print_result 1 "Composer dependencies installed"
    echo "   → Run: composer install"
fi

# Check npm
if command -v npm &> /dev/null; then
    print_result 0 "npm installed"
else
    print_result 1 "npm installed"
fi

# Check node_modules
if [ -d "node_modules" ]; then
    print_result 0 "npm dependencies installed"
else
    print_result 1 "npm dependencies installed"
    echo "   → Run: npm install"
fi

echo ""

# ============================================================
# 4. DATABASE CHECKS
# ============================================================
echo "4️⃣ Database Checks"
echo "---"

# Extract database credentials from .env
DB_HOST=$(grep -oP '(?<=DB_HOST=).*' .env | tr -d '\r')
DB_DATABASE=$(grep -oP '(?<=DB_DATABASE=).*' .env | tr -d '\r')
DB_USERNAME=$(grep -oP '(?<=DB_USERNAME=).*' .env | tr -d '\r')
DB_PASSWORD=$(grep -oP '(?<=DB_PASSWORD=).*' .env | tr -d '\r')

# Check if MySQL is running
if mysql -h "$DB_HOST" -u "$DB_USERNAME" -p"$DB_PASSWORD" -e "SELECT 1" &>/dev/null; then
    print_result 0 "MySQL connection successful"
else
    print_result 1 "MySQL connection successful"
    echo "   → Start MySQL and ensure credentials are correct in .env"
fi

# Check if database exists
if mysql -h "$DB_HOST" -u "$DB_USERNAME" -p"$DB_PASSWORD" -e "USE $DB_DATABASE;" &>/dev/null; then
    print_result 0 "Database exists"
    
    # Check if tables exist
    table_count=$(mysql -h "$DB_HOST" -u "$DB_USERNAME" -p"$DB_PASSWORD" "$DB_DATABASE" -se "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE();" 2>/dev/null)
    if [ "$table_count" -gt 0 ]; then
        print_result 0 "Database tables exist ($table_count tables)"
    else
        print_result 1 "Database tables exist"
        echo "   → Run: php artisan migrate --seed"
    fi
else
    print_result 1 "Database exists"
    echo "   → Run: php artisan migrate:fresh --seed"
fi

echo ""

# ============================================================
# 5. LARAVEL CHECKS
# ============================================================
echo "5️⃣ Laravel Framework Checks"
echo "---"

# Check if artisan works
if php artisan --version &>/dev/null; then
    print_result 0 "Laravel artisan command works"
    laravel_version=$(php artisan --version | grep -oP 'Laravel\s*\K[0-9.]+')
    echo "   Laravel version: $laravel_version"
else
    print_result 1 "Laravel artisan command works"
fi

# Check cache directory permissions
if [ -w "bootstrap/cache" ]; then
    print_result 0 "bootstrap/cache directory writable"
else
    print_result 1 "bootstrap/cache directory writable"
    echo "   → Run: chmod -R 775 bootstrap/cache"
fi

# Check storage directory permissions
if [ -w "storage" ]; then
    print_result 0 "storage directory writable"
else
    print_result 1 "storage directory writable"
    echo "   → Run: chmod -R 775 storage"
fi

echo ""

# ============================================================
# 6. ROUTE & CONFIGURATION CHECKS
# ============================================================
echo "6️⃣ Route & Configuration Checks"
echo "---"

# Check if routes are registered
if php artisan route:list 2>/dev/null | grep -q "dashboard"; then
    print_result 0 "Dashboard route registered"
else
    print_result 1 "Dashboard route registered"
fi

if php artisan route:list 2>/dev/null | grep -q "alerts"; then
    print_result 0 "Alert routes registered"
else
    print_result 1 "Alert routes registered"
fi

if php artisan route:list 2>/dev/null | grep -q "sensors"; then
    print_result 0 "Sensor routes registered"
else
    print_result 1 "Sensor routes registered"
fi

if php artisan route:list 2>/dev/null | grep -q "api/chart-data"; then
    print_result 0 "Chart API routes registered"
else
    print_result 1 "Chart API routes registered"
fi

echo ""

# ============================================================
# 7. CODE QUALITY CHECKS
# ============================================================
echo "7️⃣ Code Quality Checks"
echo "---"

# Check for critical errors in key files
critical_files=(
    "app/Http/Controllers/DashboardController.php"
    "app/Http/Controllers/AlertController.php"
    "app/Http/Controllers/Api/ChartController.php"
    "app/Http/Middleware/CheckRole.php"
)

for file in "${critical_files[@]}"; do
    if php -l "$file" &>/dev/null; then
        print_result 0 "PHP syntax OK: $file"
    else
        print_result 1 "PHP syntax OK: $file"
    fi
done

echo ""

# ============================================================
# 8. FEATURE VERIFICATION
# ============================================================
echo "8️⃣ Feature Verification"
echo "---"

# Check for RBAC middleware
if grep -q "check_role" bootstrap/app.php; then
    print_result 0 "RBAC middleware registered"
else
    print_result 1 "RBAC middleware registered"
fi

# Check for API throttling
if grep -q "api_throttle" bootstrap/app.php; then
    print_result 0 "API throttle middleware registered"
else
    print_result 1 "API throttle middleware registered"
fi

# Check for Toast component
if grep -q "showToast" resources/views/components/toast.blade.php 2>/dev/null; then
    print_result 0 "Toast component implemented"
else
    print_result 1 "Toast component implemented"
fi

# Check for Chart integration
if grep -q "Chart.js" resources/views/sensors/show.blade.php 2>/dev/null; then
    print_result 0 "Chart.js integration in sensor view"
else
    print_result 1 "Chart.js integration in sensor view"
fi

# Check for validation error display
if grep -q "@error" resources/views/sensors/create.blade.php 2>/dev/null; then
    print_result 0 "Validation error display in forms"
else
    print_result 1 "Validation error display in forms"
fi

echo ""

# ============================================================
# 9. DOCUMENTATION CHECKS
# ============================================================
echo "9️⃣ Documentation Checks"
echo "---"

doc_files=(
    "README_SETUP.md"
    "DEPLOYMENT.md"
    "REFACTORING_SUMMARY.md"
)

for file in "${doc_files[@]}"; do
    if [ -f "$file" ]; then
        lines=$(wc -l < "$file")
        print_result 0 "Documentation: $file ($lines lines)"
    else
        print_result 1 "Documentation: $file"
    fi
done

echo ""

# ============================================================
# 10. SUMMARY & RECOMMENDATIONS
# ============================================================
echo "=================================================="
echo "TEST SUMMARY"
echo "=================================================="
echo -e "${GREEN}Passed: $TESTS_PASSED${NC}"
echo -e "${RED}Failed: $TESTS_FAILED${NC}"
total=$((TESTS_PASSED + TESTS_FAILED))
percentage=$((TESTS_PASSED * 100 / total))
echo "Coverage: ${percentage}% ($TESTS_PASSED/$total)"
echo ""

if [ $TESTS_FAILED -eq 0 ]; then
    echo -e "${GREEN}✓ All checks passed! System is ready for testing.${NC}"
    echo ""
    echo "Next steps:"
    echo "1. Start Laravel: php artisan serve"
    echo "2. Access dashboard: http://127.0.0.1:8000"
    echo "3. Login with credentials from README_SETUP.md"
    echo "4. Test all features and report any issues"
else
    echo -e "${YELLOW}⚠ Some checks failed. Please fix the issues above.${NC}"
    echo ""
    echo "Common fixes:"
    echo "1. Missing dependencies: composer install && npm install"
    echo "2. Database issues: php artisan migrate:fresh --seed"
    echo "3. Permission issues: chmod -R 775 storage bootstrap/cache"
    echo "4. Environment config: cp .env.example .env && php artisan key:generate"
fi

echo ""
echo "For detailed documentation, see:"
echo "- README_SETUP.md - Installation and usage"
echo "- DEPLOYMENT.md - Production deployment"
echo "- REFACTORING_SUMMARY.md - Complete implementation details"
echo ""
