## Prerequisites
PHP: 8.1 or higher
MySQL: 8.0 or higher
Web Server: Nginx or Apache
Composer: Latest version
Node.js: 16+ (for asset compilation if needed)

# Create .env file and copy the content from .env.example file 
cp .env.example .env

# Create database connection
DB_CONNECTION=sqlite
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=

# Install dependencies (dev)
composer install 
# Install dependencies (production only)
composer install --no-dev --optimize-autoloader

# API Keys
NEWSAPI_KEY=your-production-newsapi-key
GUARDIAN_API_KEY=your-production-guardian-key
NYTIMES_API_KEY=your-production-nytimes-key

# Run migrations
php artisan migrate --force

# Optimize for production
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# Initial data fetch
php artisan news:fetch