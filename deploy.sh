#!/bin/bash

# Krayin CRM - cPanel Deployment Script
# This script prepares your Laravel application for deployment

echo "========================================="
echo "Krayin CRM - Deployment Preparation Script"
echo "========================================="
echo ""

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Configuration
DEPLOY_DIR="./deploy"
DOMAIN="studentportal.snzventures.com"

# Function to print colored output
print_success() {
    echo -e "${GREEN}✓ $1${NC}"
}

print_error() {
    echo -e "${RED}✗ $1${NC}"
}

print_warning() {
    echo -e "${YELLOW}⚠ $1${NC}"
}

# Check if we're in the right directory
if [ ! -f "artisan" ]; then
    print_error "artisan file not found. Please run this script from the project root."
    exit 1
fi

print_success "Found Laravel project"

# Create deployment directory
echo ""
echo "Step 1: Creating deployment directory..."
rm -rf $DEPLOY_DIR
mkdir -p $DEPLOY_DIR
print_success "Deployment directory created: $DEPLOY_DIR"

# Copy necessary files and directories
echo ""
echo "Step 2: Copying project files..."

# Directories to copy
DIRS=(
    "app"
    "bootstrap"
    "config"
    "database"
    "lang"
    "packages"
    "public"
    "resources"
    "routes"
    "storage"
    "tests"
)

for dir in "${DIRS[@]}"; do
    if [ -d "$dir" ]; then
        cp -r "$dir" "$DEPLOY_DIR/$dir"
        print_success "Copied: $dir/"
    else
        print_warning "Directory not found: $dir/"
    fi
done

# Files to copy
FILES=(
    "composer.json"
    "composer.lock"
    "artisan"
)

for file in "${FILES[@]}"; do
    if [ -f "$file" ]; then
        cp "$file" "$DEPLOY_DIR/$file"
        print_success "Copied: $file"
    else
        print_warning "File not found: $file"
    fi
done

print_success "All files copied"

# Create production .env if it doesn't exist
echo ""
echo "Step 3: Setting up .env file..."
if [ ! -f "$DEPLOY_DIR/.env" ]; then
    if [ -f ".env.production.example" ]; then
        cp .env.production.example "$DEPLOY_DIR/.env"
        print_success "Created .env from .env.production.example"
        print_warning "Please update $DEPLOY_DIR/.env with your production settings"
    else
        cp .env.example "$DEPLOY_DIR/.env" 2>/dev/null || echo "APP_ENV=production" > "$DEPLOY_DIR/.env"
        print_warning "Created basic .env file. Please update it with production settings."
    fi
else
    print_success ".env already exists in deploy directory"
fi

# Remove development files
echo ""
echo "Step 4: Removing development files..."

# Remove node_modules if it was copied
if [ -d "$DEPLOY_DIR/node_modules" ]; then
    rm -rf "$DEPLOY_DIR/node_modules"
    print_success "Removed: node_modules/"
fi

# Remove .git if it was copied
if [ -d "$DEPLOY_DIR/.git" ]; then
    rm -rf "$DEPLOY_DIR/.git"
    print_success "Removed: .git/"
fi

# Remove .github if it was copied
if [ -d "$DEPLOY_DIR/.github" ]; then
    rm -rf "$DEPLOY_DIR/.github"
    print_success "Removed: .github/"
fi

# Remove log files
find "$DEPLOY_DIR/storage/logs" -name "*.log" -type f -delete 2>/dev/null
print_success "Removed log files"

# Remove cached files
rm -f "$DEPLOY_DIR/bootstrap/cache/*.php" 2>/dev/null
print_success "Removed cached files"

# Set proper permissions
echo ""
echo "Step 5: Setting file permissions..."
chmod -R 755 "$DEPLOY_DIR/storage"
chmod -R 755 "$DEPLOY_DIR/bootstrap/cache"
print_success "Permissions set for storage/ and bootstrap/cache/"

# Create deployment info file
echo ""
echo "Step 6: Creating deployment info..."
cat > "$DEPLOY_DIR/DEPLOYMENT_INFO.txt" << EOF
Deployment Package
==================
Generated: $(date)
Domain: $DOMAIN
Project: Krayin CRM

Next Steps:
1. Upload this entire 'deploy' folder to your cPanel server
2. Move contents to: /home2/origamic/studentportal.snzventures.com/
3. Update .env file with your production database credentials
4. Run: composer install --no-dev --optimize-autoloader
5. Run: php artisan key:generate
6. Run: php artisan migrate --force
7. Run: php artisan config:cache
8. Run: php artisan route:cache
9. Run: php artisan view:cache
10. Set permissions: chmod -R 755 storage/ bootstrap/cache/

For detailed instructions, see DEPLOYMENT.md
EOF
print_success "Created DEPLOYMENT_INFO.txt"

# Create zip archive
echo ""
echo "Step 7: Creating deployment archive..."
cd $DEPLOY_DIR
zip -r ../deploy.zip . -x "*.git*" -x "node_modules/*" -x ".github/*" > /dev/null 2>&1
cd ..
if [ -f "deploy.zip" ]; then
    print_success "Created deploy.zip ($(du -h deploy.zip | cut -f1))"
else
    print_warning "Could not create deploy.zip. You can manually zip the deploy folder."
fi

# Summary
echo ""
echo "========================================="
echo -e "${GREEN}Deployment Preparation Complete!${NC}"
echo "========================================="
echo ""
echo "Deployment package location: $DEPLOY_DIR/"
echo "Archive location: deploy.zip"
echo ""
echo "Next steps:"
echo "1. Review and update $DEPLOY_DIR/.env with production settings"
echo "2. Upload deploy.zip to cPanel OR upload the deploy/ folder contents"
echo "3. Follow the post-upload steps in DEPLOYMENT.md"
echo ""
echo "Quick upload options:"
echo "  Option A: Upload deploy.zip and extract in cPanel File Manager"
echo "  Option B: Upload deploy/ folder contents via FTP"
echo "  Option C: Use cPanel's File Manager to upload individual files"
echo ""
print_warning "Remember to:"
print_warning "  - Update .env with correct database credentials"
print_warning "  - Install SSL certificate"
print_warning "  - Set proper file permissions"
print_warning "  - Run composer install on server (if vendor/ not uploaded)"
echo ""