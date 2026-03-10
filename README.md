# MizoBilling

Open-source hosting & server billing panel built with Laravel 11. Inspired by WHMCS, Paymenter, and CtrlPanel.gg.

## Features

- **Client Area** — Browse store, place orders, manage services, view invoices & payments
- **Admin Panel** — AdminLTE 3 dashboard with full CRUD for categories, products, customers, services, orders, invoices, and payments
- **Role-based Access** — Users and admins share one auth system; admins get access to `/admin`
- **Order Workflow** — Customer places order → Admin accepts & provisions → Service created + Invoice generated
- **Service Lifecycle** — Pending → Active → Suspended / Terminated / Cancelled
- **Invoice & Payment Tracking** — Auto-calculated totals, payment recording, status updates

## Tech Stack

- **Framework**: Laravel 11 (PHP 8.2+)
- **Auth**: Laravel Breeze (Blade)
- **Client UI**: Tailwind CSS 3 + Vite
- **Admin UI**: AdminLTE 3 (CDN)
- **Database**: MySQL / MariaDB
- **Server**: Nginx + PHP-FPM

## Installation

```bash
# Clone the repository
git clone https://github.com/your-org/mizo-billing.git
cd mizo-billing

# Install dependencies
composer install
npm install && npm run build

# Configure environment
cp .env.example .env
php artisan key:generate
# Edit .env with your database credentials

# Run migrations and seed
php artisan migrate --seed

# Start development server
php artisan serve
```

## Default Admin Account

After seeding, login with:
- **Email**: admin@admin
- **Password**: password

> Change this immediately in production.

## Artisan Commands

```bash
# Promote a user to admin
php artisan make:admin user@example.com

# View billing statistics
php artisan billing:stats
```

## Production Deployment (Nginx)

```nginx
server {
    server_name your-domain.com;
    root /var/www/zobill/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.4-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

After deploying:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan storage:link
chown -R www-data:www-data storage bootstrap/cache
```

## License

MIT License. See [LICENSE](LICENSE) for details.
