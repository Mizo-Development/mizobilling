# Contributing to MizoBilling

Thank you for your interest in contributing to MizoBilling! This guide will help you get started.

## Development Setup

1. **Fork** the repository and clone your fork
2. Install dependencies:
   ```bash
   composer install
   npm install
   ```
3. Copy `.env.example` to `.env` and configure your database
4. Run migrations: `php artisan migrate --seed`
5. Start dev servers:
   ```bash
   php artisan serve
   npm run dev
   ```

## How to Contribute

### Reporting Bugs

- Use the [GitHub Issues](https://github.com/mizodevelopment/mizobilling/issues) page
- Include steps to reproduce, expected behavior, and actual behavior
- Include your PHP version, Laravel version, and browser info

### Suggesting Features

- Open an issue with the "enhancement" label
- Describe the feature, why it's needed, and how it should work

### Submitting Code

1. Create a feature branch from `master`:
   ```bash
   git checkout -b feature/your-feature-name
   ```
2. Make your changes following the coding standards below
3. Test your changes thoroughly
4. Commit with clear, descriptive messages
5. Push and open a Pull Request

## Coding Standards

- Follow [PSR-12](https://www.php-fig.org/psr/psr-12/) for PHP code
- Use Laravel conventions for naming (controllers, models, migrations)
- Use Tailwind CSS utilities for client-side styling
- Keep AdminLTE conventions for admin panel views
- Write meaningful commit messages

## Creating Extensions

See the extension system in `app/Extensions/` for adding new server provisioning providers.

## Creating Themes

See `themes/README.md` for the full theme development guide.

## Areas Where Help is Needed

- Additional payment gateway extensions (Stripe, PayPal, Mollie)
- Additional server provisioning extensions (Virtualizor, cPanel, Plesk)
- Translations / internationalization
- Automated testing (PHPUnit tests)
- Documentation improvements
- UI/UX improvements

## Code of Conduct

Be respectful and constructive. We're all here to build something great together.
