#!/bin/bash
# ISP Billing Pro - Shared Hosting Deployment Script
# Upload all files to your shared hosting, then run this via SSH or cPanel Terminal

echo "========================================"
echo " ISP Billing Pro - Deployment"
echo "========================================"

# Navigate to project root
cd "$(dirname "$0")"

# Install dependencies (if composer is available)
if command -v composer &> /dev/null; then
    echo "[1/6] Installing dependencies..."
    composer install --no-dev --optimize-autoloader
else
    echo "[1/6] SKIP: composer not available (upload vendor/ folder manually)"
fi

# Copy .env.example to .env if not exists
if [ ! -f .env ]; then
    echo "[2/6] Creating .env from .env.example..."
    cp .env.example .env
    echo ">> EDIT .env with your database credentials and APP_URL!"
else
    echo "[2/6] .env already exists"
fi

# Generate app key if not set
if grep -q "APP_KEY=$" .env 2>/dev/null || ! grep -q "APP_KEY=base64" .env 2>/dev/null; then
    echo "[3/6] Generating application key..."
    php artisan key:generate
else
    echo "[3/6] APP_KEY already set"
fi

# Create storage link
echo "[4/6] Creating storage symlink..."
php artisan storage:link 2>/dev/null || echo ">> Symlink may already exist or not supported"

# Run migrations
echo "[5/6] Running database migrations..."
php artisan migrate --force

# Optimize
echo "[6/6] Optimizing application..."
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo ""
echo "========================================"
echo " Deployment Complete!"
echo "========================================"
echo ""
echo " Next Steps:"
echo " 1. Set your domain to point to the /public folder"
echo " 2. Edit .env with your MySQL credentials"
echo " 3. Login: admin@isp.com / password"
echo ""
