# Laravel React Starter Kit

A starter kit for building modern web applications with Laravel, Inertia.js, React, and TypeScript.

## Tech Stack

**Backend:** PHP 8.5, Laravel 13, Fortify (authentication), Wayfinder (typed routes)

**Frontend:** React 19, Inertia.js v2, TypeScript, Tailwind CSS v4, Radix UI

**Dev Tools:** Pest (testing), Pint (formatting), Larastan (static analysis), Rector (refactoring), ESLint, Prettier

## Requirements

- PHP 8.5+
- Composer
- Bun
- [Laravel Herd](https://herd.laravel.com/)

## Installation

```bash
composer run setup
```

Or manually:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
bun install
bun run build
```

## Development

The application is served by Laravel Herd automatically. Run Vite for frontend hot-reloading:

```bash
bun run dev
```

## Testing

```bash
# Run all tests
composer run test

# Run with filter
php artisan test --filter=TestName
```

## Code Quality

```bash
# Run all checks (Rector, PHPStan, Pint, tests, ESLint, Prettier, TypeScript)
composer run check

# PHP formatting
composer run lint

# Static analysis
composer run phpstan

# Rector refactoring
composer run rector

# Frontend lint & format
bun run lint
bun run format
bun run types:check
```

## License

MIT
