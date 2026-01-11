#!/bin/bash

# EventPro Deployment Script
# Usage: ./deploy.sh [environment]
# Example: ./deploy.sh production

set -e

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Default environment
ENV=${1:-production}

echo -e "${GREEN}🚀 Starting EventPro deployment for: $ENV${NC}"

# Change to project directory
cd "$(dirname "$0")"

# Check if we're in the right directory
if [ ! -f "composer.json" ]; then
    echo -e "${RED}❌ Error: composer.json not found. Please run this script from the project directory.${NC}"
    exit 1
fi

# Pull latest changes (if using git)
if [ -d ".git" ]; then
    echo -e "${YELLOW}📦 Pulling latest changes...${NC}"
    git pull origin main || echo -e "${YELLOW}⚠️  Git pull failed, continuing with existing code...${NC}"
fi

# Install dependencies
echo -e "${YELLOW}📦 Installing dependencies...${NC}"
composer install --no-dev --optimize-autoloader --no-interaction

# Clear and warmup cache
echo -e "${YELLOW}🗑️  Clearing cache...${NC}"
php bin/console cache:clear --env=$ENV --no-warmup 2>/dev/null || true
php bin/console cache:warmup --env=$ENV

# Database operations (if not dev)
if [ "$ENV" != "dev" ]; then
    echo -e "${YELLOW}🗄️  Running database migrations...${NC}"
    php bin/console doctrine:migrations:migrate --no-interaction --env=$ENV
    
    echo -e "${YELLOW}📊 Warming up query cache...${NC}"
    php bin/console doctrine:cache:clear-query --env=$ENV 2>/dev/null || true
fi

# Set permissions
echo -e "${YELLOW}🔒 Setting permissions...${NC}"
chmod 755 var/
chmod 755 var/log/
chmod 755 var/cache/
chmod 644 public/index.php

# Install assets (if any)
if [ -d "assets" ] && [ -f "package.json" ]; then
    echo -e "${YELLOW}🎨 Building assets...${NC}"
    npm install 2>/dev/null || echo -e "${YELLOW}⚠️  npm install skipped (npm not available)${NC}"
    npm run build 2>/dev/null || echo -e "${YELLOW}⚠️  npm build skipped${NC}"
fi

# Final cache clear
echo -e "${YELLOW}🗑️  Final cache clear...${NC}"
php bin/console cache:clear --env=$ENV

# Display deployment info
echo ""
echo -e "${GREEN}✅ Deployment completed successfully!${NC}"
echo ""
echo -e "${YELLOW}📝 Next steps:${NC}"
echo "1. Verify your application at http://localhost:8080"
echo "2. Check logs: tail -f var/log/prod.log"
echo "3. Test critical pages: /, /login, /register"
echo ""

if [ "$ENV" == "production" ]; then
    echo -e "${YELLOW}🔒 Security reminders for production:${NC}"
    echo "- Ensure APP_SECRET is a strong random string"
    echo "- Verify HTTPS is enabled"
    echo "- Check that debug mode is disabled"
fi

