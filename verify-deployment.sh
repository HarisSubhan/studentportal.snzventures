#!/bin/bash

# Krayin CRM - Post-Deployment Verification Script
# Run this script on your cPanel server after uploading files

echo "========================================="
echo "Krayin CRM - Deployment Verification"
echo "========================================="
echo ""

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m'

print_success() {
    echo -e "${GREEN}✓ $1${NC}"
}

print_error() {
    echo -e "${RED}✗ $1${NC}"
}

print_warning() {
    echo -e "${YELLOW}⚠ $1${NC}"
}

# Track issues
ISSUES=0

# Check if we're in the right directory
echo "1. Checking project structure..."
if [ ! -f "artisan" ]; then
    print_error "artisan file not found. Are you in the correct directory?"
    exit 1
fi
print_success "artisan file found"

if [ ! -d "vendor" ]; then
    print_error "vendor/ directory not found. Run: composer install --no-dev"
    ISSUES=$((ISSUES+1))
else
    print_success "vendor/ directory exists"
fi

if [ ! -f ".env" ]; then
    print_error ".env file not found. Create it from .env.production.example"
    ISSUES=$((ISSUES+1))
else
    print_success ".env file exists"
fi

echo ""
echo "2. Checking file permissions..."
if [ -d "storage" ]; then
    STORAGE_PERMS=$(stat -c "%a" storage 2>/dev/null || stat -f "%Lp" storage 2>/dev/null)
    if [ "$STORAGE_PERMS" = "755" ] || [ "$STORAGE_PERMS" = "775" ]; then
        print_success "storage/ permissions: $STORAGE_PERMS"
    else
        print_warning "storage/ permissions: $STORAGE_PERMS (recommended: 755)"
        ISSUES=$((ISSUES+1))
    fi
else
    print_error "storage/ directory not found"
    ISSUES=$((ISSUES+1))
fi

if [ -d "bootstrap/cache" ]; then
    CACHE_PERMS=$(stat -c "%a" bootstrap/cache 2>/dev/null || stat -f "%Lp" bootstrap/cache 2>/dev/null)
    if [ "$CACHE_PERMS" = "755" ] || [ "$CACHE_PERMS" = "775" ]; then
        print_success "bootstrap/cache/ permissions: $CACHE_PERMS"
    else
        print_warning "bootstrap/cache/ permissions: $CACHE_PERMS (recommended: 755)"
        ISSUES=$((ISSUES+1))
    fi
else
    print_error "bootstrap/cache/ directory not found"
    ISSUES=$((ISSUES+1))
fi

echo ""
echo "3. Checking PHP configuration..."
PHP_VERSION=$(php -v | grep -oP '\d+\.\d+' | head -1)
if [ "$PHP_VERSION" \> "8.2" ]; then
    print_success "PHP version: $PHP_VERSION"
else
    print_warning "PHP version: $PHP_VERSION (recommended: 8.3+)"
    ISSUES=$((ISSUES+1))
fi

# Check PHP extensions
echo ""
echo "4. Checking PHP extensions..."
EXTENSIONS=("bcmath" "curl" "dom" "fileinfo" "gd" "intl" "json" "mbstring" "openssl" "pdo_mysql" "tokenizer" "xml" "zip")
MISSING_EXTENSIONS=()

for ext in "${EXTENSIONS[@]}"; do
    if php -m | grep -qi "^$ext$"; then
        print_success "$ext extension enabled"
    else
        print_error "$ext extension NOT found"
        MISSING_EXTENSIONS+=("$ext")
        ISSUES=$((ISSUES+1))
    fi
done

echo ""
echo "5. Checking .env configuration..."
if [ -f ".env" ]; then
    # Source the .env file
    source .env
    
    if [ "$APP_ENV" = "production" ]; then
        print_success "APP_ENV=production"
    else
        print_warning "APP_ENV=$APP_ENV (should be 'production')"
        ISSUES=$((ISSUES+1))
    fi
    
    if [ "$APP_DEBUG" = "false" ]; then
        print_success "APP_DEBUG=false"
    else
        print_warning "APP_DEBUG=$APP_DEBUG (should be 'false' in production)"
        ISSUES=$((ISSUES+1))
    fi
    
    if [ -n "$APP_KEY" ]; then
        print_success "APP_KEY is set"
    else
        print_error "APP_KEY is not set. Run: php artisan key:generate"
        ISSUES=$((ISSUES+1))
    fi
    
    if [ -n "$DB_DATABASE" ]; then
        print_success "DB_DATABASE is configured"
    else
        print_error "DB_DATABASE is not set"
        ISSUES=$((ISSUES+1))
    fi
    
    if [ -n "$DB_USERNAME" ]; then
        print_success "DB_USERNAME is configured"
    else
        print_error "DB_USERNAME is not set"
        ISSUES=$((ISSUES+1))
    fi
fi

echo ""
echo "6. Checking Laravel cache..."
if [ -d "bootstrap/cache" ]; then
    if [ -f "bootstrap/cache/config.php" ]; then
        print_success "config cache exists"
    else
        print_warning "config cache not found. Run: php artisan config:cache"
    fi
    
    if [ -f "bootstrap/cache/routes.php" ]; then
        print_success "routes cache exists"
    else
        print_warning "routes cache not found. Run: php artisan route:cache"
    fi
    
    if [ -f "bootstrap/cache/views.php" ]; then
        print_success "views cache exists"
    else
        print_warning "views cache not found. Run: php artisan view:cache"
    fi
fi

echo ""
echo "7. Checking storage link..."
if [ -L "public/storage" ]; then
    print_success "storage link exists"
elif [ -d "public/storage" ]; then
    print_warning "public/storage is a directory, not a symlink. Run: php artisan storage:link"
else
    print_warning "storage link not found. Run: php artisan storage:link"
fi

echo ""
echo "8. Testing database connection..."
php artisan db:show --count=1 > /dev/null 2>&1
if [ $? -eq 0 ]; then
    print_success "Database connection successful"
else
    print_error "Database connection failed. Check your .env database credentials"
    ISSUES=$((ISSUES+1))
fi

echo ""
echo "9. Checking public directory..."
if [ -f "public/index.php" ]; then
    print_success "public/index.php exists"
else
    print_error "public/index.php not found"
    ISSUES=$((ISSUES+1))
fi

if [ -f "public/.htaccess" ]; then
    print_success "public/.htaccess exists"
else
    print_warning "public/.htaccess not found"
fi

echo ""
echo "10. Checking build assets..."
if [ -d "public/build" ]; then
    print_success "public/build/ directory exists"
    if [ -f "public/build/manifest.json" ]; then
        print_success "Build manifest found"
    else
        print_warning "Build manifest not found. Run: npm run build"
    fi
else
    print_warning "public/build/ not found. Run: npm run build"
fi

echo ""
echo "========================================="
if [ $ISSUES -eq 0 ]; then
    echo -e "${GREEN}✓ All checks passed!${NC}"
    echo "========================================="
    echo ""
    echo "Your deployment looks good!"
    echo "Visit your domain to test the application."
else
    echo -e "${YELLOW}⚠ Found $ISSUES issue(s)${NC}"
    echo "========================================="
    echo ""
    echo "Please fix the issues above before going live."
    echo "Refer to DEPLOYMENT.md for troubleshooting."
fi
echo ""