---
name: setup-essentials
description: "Use this skill to set up nunomaduro/essentials in a Laravel project. Trigger when the user asks to add better defaults, set up essentials, install nunomaduro/essentials, configure strict models, immutable dates, or force HTTPS. Covers: installation, config/essentials.php configuration, strict models, eager loading, immutable dates, HTTPS enforcement, safe console, asset prefetching, stray request prevention, and faked sleep. Do not use for Pint, Rector, runtime debugging, test writing, or code formatting."
license: MIT
metadata:
  author: reinerttomas@gmail.com
---

# Setup Essentials for Laravel

## Overview

This skill sets up `nunomaduro/essentials` — a package that provides better defaults for Laravel applications including strict models, immutable dates, forced HTTPS, safe console protection, and more.

Requires PHP 8.3+ and Laravel 11+.

## Phase 1: Installation

Install the package:

```bash
composer require nunomaduro/essentials
```

## Phase 2: Publish Configuration

Publish the configuration file:

```bash
php artisan vendor:publish --tag=essentials-config
```

This creates `config/essentials.php` with the following structure:

```php
<?php

return [
    NunoMaduro\Essentials\Configurables\ShouldBeStrict::class => true,
    NunoMaduro\Essentials\Configurables\Unguard::class => false,
    // ... other configurables
];
```

## Phase 3: Clean Up AppServiceProvider

After installation, review `app/Providers/AppServiceProvider.php` and remove any code that duplicates what essentials now configures via `config/essentials.php`. Compare each enabled configurable against the provider's `boot()` method — if essentials handles it, the manual setup is redundant and should be removed. Clean up any unused `use` imports afterward.

## Phase 4: Review Configuration

Review each option in `config/essentials.php` and adjust as needed:

| Feature | Class | Default | Description |
|---------|-------|---------|-------------|
| Strict Models | `ShouldBeStrict` | `true` | Prevents undefined attribute access, blocks lazy loading, enforces valid assignments |
| Unguard | `Unguard` | `false` | **Keep disabled** — models must stay guarded for mass assignment protection |
| Eager Loading | Auto eager loading | `true` | Automatically loads relationships from model's `$with` property |
| Immutable Dates | Immutable dates | `true` | Uses `CarbonImmutable` instead of mutable date objects |
| Force HTTPS | Force HTTPS | `true` | Generates all URLs with `https://` protocol |
| Safe Console | Safe console | `true` | Blocks destructive commands (e.g., `migrate:fresh`) in production |
| Asset Prefetching | Asset prefetching | `true` | Aggressively preloads assets via Laravel Vite |
| Prevent Stray Requests | Stray requests | `true` | Ensures HTTP calls in tests are explicitly faked |
| Fake Sleep | Fake sleep | `true` | Prevents unexpected delays during test execution |

### Important

- **Unguard must remain `false`** — this project uses guarded models for mass assignment protection.
- Do NOT use `essentials:pint` or `essentials:rector` commands — this project manages Pint and Rector separately.

## Phase 4: Verification

After setup, verify everything works:

1. Run `php artisan test --compact` — all existing tests should pass
2. Check for any lazy loading violations or strict model errors in application pages
3. Verify URLs are generated with HTTPS
4. Confirm `config/essentials.php` exists and `Unguard` is set to `false`

## Common Pitfalls

- Enabling `Unguard` — disables mass assignment protection globally, which is a security risk
- Strict models breaking existing code — lazy loading violations will throw exceptions; fix by adding `$with` to models or using `->load()` / `::with()`
- Force HTTPS in local development — may cause issues if local environment doesn't support HTTPS (Laravel Herd supports it by default)
- Prevent stray requests failing tests — any HTTP call in tests that isn't faked will throw; add `Http::fake()` for all external calls in tests
- Immutable dates breaking code that mutates Carbon instances — replace `$date->addDay()` with `$date = $date->addDay()`
