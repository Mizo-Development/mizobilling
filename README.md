<p align="center">
  <h1 align="center">MizoBilling</h1>
  <p align="center">
    Open-source hosting & server billing panel built with Laravel.
    <br />
    Inspired by WHMCS, Paymenter, and CtrlPanel.gg.
    <br />
    <a href="#installation"><strong>Get Started »</strong></a>
    ·
    <a href="https://github.com/mizodevelopment/mizobilling/issues">Report Bug</a>
    ·
    <a href="https://github.com/mizodevelopment/mizobilling/issues">Request Feature</a>
  </p>
</p>

---

## ✨ Features

### Client Area
- **Store & Ordering** — Browse products, place orders with instant provisioning
- **Service Management** — View, manage, and monitor active services
- **Invoices & Payments** — View invoices, track payment history, apply coupons at checkout
- **Support Tickets** — Create tickets with priority levels and department routing
- **Announcements** — Stay updated with company announcements
- **Two-Factor Auth** — TOTP 2FA via Google Authenticator with backup codes
- **Credits System** — User balance/credits display

### Admin Panel
- **Dashboard** — Overview with billing statistics
- **Product Management** — Categories, products with configurable pricing and billing cycles
- **Customer Management** — User accounts, admin promotion
- **Order Workflow** — Approve/reject orders, automatic service provisioning
- **Invoice & Payment Tracking** — Auto-generated invoices, manual payment recording
- **Coupon System** — Percentage/fixed discounts, usage limits, date ranges, per-product targeting
- **Support Tickets** — Reply, close, reopen customer tickets with department filters
- **Announcements** — Create and manage announcements with scheduling
- **Email Templates** — 6 configurable notification templates with live preview editor
- **Audit Log** — Track all admin actions with filterable history
- **Comprehensive Settings** — Company info, SMTP/mail, billing defaults, security, maintenance mode

### Server Provisioning
- **Pterodactyl Integration** — Auto-create servers on order, configurable nests/eggs/nodes/locations
- **Extension System** — Pluggable server provisioning architecture (easy to add new providers)

### Theme System
- **5 Built-in Themes** — Pterodactyl (default), Midnight, Emerald, Rose, Slate
- **File-based Custom Themes** — Override any view, add components, custom CSS, hooks, and static assets
- **DB Custom Themes** — Create CSS-only themes from the admin panel with code editor
- **Hook System** — 7 injection points in layouts for theme extensions
- **Theme Documentation** — Full developer guide in `themes/README.md`

### Automation
- **Auto-suspend** — Automatically suspend services with overdue invoices
- **Renewal Invoices** — Auto-generate invoices for upcoming service renewals
- **Payment Reminders** — Daily reminders for invoices approaching due date

---

## 🛠 Tech Stack

| Layer | Technology |
|-------|-----------|
| **Framework** | Laravel 11 (PHP 8.2+) |
| **Auth** | Laravel Breeze (Blade) + TOTP 2FA |
| **Client UI** | Tailwind CSS v4 + Alpine.js + Vite |
| **Admin UI** | AdminLTE 3 (CDN) |
| **Database** | MySQL / MariaDB |
| **Server** | Nginx + PHP-FPM |
| **Provisioning** | Pterodactyl Panel API |

---

## 📦 Installation

### Requirements
- PHP 8.2+
- Composer 2.x
- Node.js 18+ & npm
- MySQL 8.0+ or MariaDB 10.6+
- Nginx or Apache

### Quick Start

```bash
# Clone the repository
git clone https://github.com/mizodevelopment/mizobilling.git
cd mizobilling

# Install PHP dependencies
composer install

# Install Node dependencies and build assets
npm install && npm run build

# Configure environment
cp .env.example .env
php artisan key:generate
```

Edit `.env` with your database credentials:
```env
DB_DATABASE=mizobilling
DB_USERNAME=your_user
DB_PASSWORD=your_password
```

```bash
# Run migrations and seed default data
php artisan migrate --seed

# Create your admin account
php artisan make:admin your@email.com

# Start development server
php artisan serve
```

Visit `http://localhost:8000` and log in.

### Default Admin Account

After seeding, a default admin exists:
- **Email**: `admin@admin`
- **Password**: `password`

> ⚠️ **Change this immediately in production.**

---

## ⚙️ Configuration

### Pterodactyl Integration

1. Go to **Admin → Extensions → Pterodactyl**
2. Enter your Pterodactyl panel URL and API key
3. Configure default nest, egg, node, and location
4. Products will auto-provision servers on order

### Email/SMTP

1. Go to **Admin → Settings → Mail tab**
2. Configure SMTP host, port, credentials, and from address
3. Use "Send Test Email" to verify
4. Customize templates at **Admin → Email Templates**

### Cron Setup

Add to your server's crontab:
```bash
* * * * * cd /path-to-mizobilling && php artisan schedule:run >> /dev/null 2>&1
```

This enables:
- Auto-suspension of overdue services
- Renewal invoice generation
- Payment reminder emails

---

## 🎨 Themes

MizoBilling supports fully customizable themes. See the [Theme Development Guide](themes/README.md).

### Built-in Themes
Select from 5 themes in **Admin → Settings → Theme tab**.

### Creating a Custom Theme

```
themes/my-theme/
├── theme.json          # Metadata & hook config
├── css/theme.css       # Custom CSS (overrides any variable)
├── views/              # Blade view overrides (mirrors resources/views/)
├── components/         # Custom Blade components
└── assets/             # Static files (images, fonts, JS)
```

Themes can override any view, register custom components (as `<x-theme::name>`), inject content at 7 hook points, and serve static assets.

---

## 🔧 Artisan Commands

```bash
# Promote a user to admin
php artisan make:admin user@example.com

# View billing statistics
php artisan billing:stats

# Run billing automation manually
php artisan billing:suspend-overdue
php artisan billing:generate-renewals
php artisan billing:send-reminders
```

---

## 🚀 Production Deployment

### Nginx Configuration

```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /var/www/mizobilling/public;
    index index.php;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.4-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### Post-Deploy Commands

```bash
composer install --no-dev --optimize-autoloader
npm install && npm run build
php artisan migrate --force
php artisan config:cache
php artisan view:cache
php artisan storage:link
chown -R www-data:www-data storage bootstrap/cache
```

### SSL with Let's Encrypt

```bash
sudo certbot --nginx -d your-domain.com
```

---

## 🤝 Contributing

Contributions are welcome! Please see [CONTRIBUTING.md](CONTRIBUTING.md) for guidelines.

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

---

## 📁 Project Structure

```
mizobilling/
├── app/
│   ├── Console/Commands/      # Artisan commands (billing automation)
│   ├── Extensions/Servers/    # Server provisioning extensions
│   ├── Http/Controllers/      # Client & Admin controllers
│   ├── Models/                # 17 Eloquent models
│   ├── Providers/             # Service providers (Theme, Mail)
│   └── Services/              # ThemeService, EmailService, ExtensionManager
├── database/
│   ├── migrations/            # 25 migrations
│   └── seeders/               # Email template seeder
├── resources/views/
│   ├── admin/                 # AdminLTE admin panel views
│   ├── auth/                  # Login, register, 2FA challenge
│   ├── layouts/               # App, guest, and admin layouts
│   ├── tickets/               # Client ticket views
│   └── ...                    # Dashboard, store, services, invoices, etc.
├── routes/
│   ├── web.php                # All web routes (113 routes)
│   └── console.php            # Scheduled commands
└── themes/                    # Custom theme directory
    ├── README.md              # Theme development guide
    └── ocean-breeze/          # Example theme
```

---

## 📄 License

This project is open-source software licensed under the [MIT License](LICENSE).

---

## 🙏 Credits

- Built with [Laravel](https://laravel.com)
- Client UI inspired by [Pterodactyl Panel](https://pterodactyl.io)
- Feature design influenced by [Paymenter](https://paymenter.org) and [FOSSBilling](https://fossbilling.org)
