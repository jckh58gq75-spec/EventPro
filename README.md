# EventPro - Event Management System

A full-featured event management system built with Symfony 8.0.

## 🚀 Quick Start

### Local Development

```bash
# Install dependencies
composer install

# Setup database
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate

# Start development server
symfony server:start
# Or: php -S localhost:8000 -t public
```

Visit `http://localhost:8000`

## 📦 Deployment Options

### Option 1: Docker (Recommended)

```bash
# Start all services
docker-compose up -d

# Setup database
docker-compose exec app php bin/console doctrine:database:create
docker-compose exec app php bin/console doctrine:migrations:migrate

# Access at http://localhost:8080
```

### Option 2: Traditional Server

#### Prerequisites
- PHP 8.4+
- MySQL 8.0+ or PostgreSQL 16+
- Apache 2.4+ or Nginx
- Composer 2+

#### Steps
```bash
# 1. Upload to server
# 2. Install dependencies
composer install --no-dev --optimize-autoloader

# 3. Configure environment
cp .env.prod .env.local
# Edit .env.local with production values

# 4. Setup database
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate

# 5. Clear cache
php bin/console cache:clear --env=prod

# 6. Set permissions
chmod 755 var/
chmod 755 var/log/
```

#### Apache Configuration
Ensure `public/.htaccess` is enabled and `mod_rewrite` is active.

#### Nginx Configuration
Use the configuration in `docker/nginx/default.conf` as a reference.

### Option 3: Platform as a Service

#### Render.com
```bash
# Connect your GitHub repository to Render
# Use the render.yaml configuration file
# Database will be auto-provisioned
```

#### Heroku
```bash
heroku create
heroku addons:create heroku-postgresql
git push heroku main
```

## 🔧 Environment Variables

### Required
- `APP_SECRET`: Strong random string (32+ characters)
- `DATABASE_URL`: Database connection string

### Optional
- `MAILER_DSN`: Email configuration
- `APP_ENV`: Environment (prod/dev)
- `APP_DEBUG`: Debug mode (0/1)

## 📁 Project Structure

```
my_project/
├── src/                 # Application source code
│   ├── Controller/     # Route controllers
│   ├── Entity/         # Database entities
│   └── Repository/     # Data access layer
├── templates/           # Twig templates
├── public/             # Web root
│   ├── index.php       # Application entry point
│   └── css/            # Stylesheets
├── config/             # Configuration files
├── var/                # Cache and logs
├── migrations/         # Database migrations
└── tests/              # Test suite
```

## 🛠️ Available Commands

```bash
# Clear cache
php bin/console cache:clear

# Database migrations
php bin/console doctrine:migrations:migrate
php bin/console doctrine:schema:update

# Create new controller
php bin/console make:controller ControllerName

# Create new entity
php bin/console make:entity EntityName

# Run tests
php bin/phpunit
```

## 🔒 Security

- Change `APP_SECRET` in production
- Use HTTPS in production
- Keep dependencies updated
- Review security settings in `config/packages/security.yaml`

## 📊 Features

- User registration and authentication
- Event creation and management
- Dashboard for organizers
- Participant registration
- Responsive design

## 🚀 Deployment Checklist

- [ ] Set strong `APP_SECRET`
- [ ] Configure production `DATABASE_URL`
- [ ] Disable debug mode (`APP_DEBUG=0`)
- [ ] Clear and warmup cache
- [ ] Set proper file permissions
- [ ] Configure web server (Apache/Nginx)
- [ ] Enable HTTPS/SSL
- [ ] Test all functionality
- [ ] Setup monitoring and backups

## 📝 License

This project is for educational and personal use.

## 🤝 Support

For deployment issues, check:
1. `var/log/prod.log` for errors
2. Server error logs
3. Database connection
4. Environment variables

