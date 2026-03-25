---
name: setup-rector
description: "Use this skill to set up Rector in a Laravel project. Trigger when the user asks to add automated refactoring, set up Rector, install rector-laravel, create rector.php config, or generate Rector rules. Covers: Rector installation, rector-laravel installation, rector.php configuration, Laravel-specific rules, baseline generation, and Composer scripts. Do not use for runtime debugging, test writing, or code formatting."
license: MIT
metadata:
  author: reinerttomas@gmail.com
---

# Setup Rector for Laravel

## Overview

This skill sets up Rector — an automated refactoring and code upgrade tool — in a Laravel project using `rector-laravel`, which provides Laravel-specific rules for facades, config, route, validation, and more.

## Phase 1: Installation

Install Rector and the Laravel extension as dev dependencies:

```bash
composer require --dev rector/rector driftingly/rector-laravel
```

- `rector/rector` is the core refactoring engine.
- `driftingly/rector-laravel` adds Laravel-specific rules (facades, helpers, config, validation, Carbon, etc.).

## Phase 2: Configuration

### Detect Laravel Version

Run `php artisan --version` to get the installed Laravel version (e.g. `Laravel Framework 13.2.0`). Extract the major version number and use it to determine the correct set list constant:

- Major `13` → `LaravelSetList::LARAVEL_130`
- Major `12` → `LaravelSetList::LARAVEL_120`
- Major `11` → `LaravelSetList::LARAVEL_110`
- Major `10` → `LaravelSetList::LARAVEL_100`

The pattern is `LARAVEL_{major}0` — append `0` to the major version number.

### Create `rector.php`

Create `rector.php` in the project root, replacing `LARAVEL_XXX` with the detected version set:

```php
<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\Php83\Rector\ClassMethod\AddOverrideAttributeToOverriddenMethodsRector;
use RectorLaravel\Set\LaravelSetList;

return RectorConfig::configure()
    ->withPaths([
        __DIR__.'/app',
        __DIR__.'/config',
        __DIR__.'/database',
        __DIR__.'/routes',
        __DIR__.'/tests',
    ])
    ->withSets([
        LaravelSetList::LARAVEL_130, // ← match to detected Laravel version
        LaravelSetList::LARAVEL_COLLECTION,
        LaravelSetList::LARAVEL_ELOQUENT_MAGIC_METHOD_TO_QUERY_BUILDER,
        LaravelSetList::LARAVEL_FACTORIES,
        LaravelSetList::LARAVEL_TESTING,
        LaravelSetList::LARAVEL_TYPE_DECLARATIONS,
        LaravelSetList::LARAVEL_ARRAY_STR_FUNCTION_TO_STATIC_CALL,
    ])
    ->withSkip([
        AddOverrideAttributeToOverriddenMethodsRector::class,
    ])
    ->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        typeDeclarations: true,
        privatization: true,
        earlyReturn: true,
        codingStyle: true,
    )
    ->withPhpSets();
```

### Configuration Explained

| Method | Purpose |
|--------|---------|
| `withPaths` | Directories to refactor — start with `app/` |
| `withSets` | Predefined rule sets — use the matching Laravel version set |
| `withRules` | Individual rules to add on top of sets |
| `withSkip` | Rules or paths to exclude from refactoring |

## Phase 3: Dry Run

Always preview changes before applying:

```bash
vendor/bin/rector process --dry-run
```

This shows what Rector **would** change without modifying any files. Review the diff output carefully.

## Phase 4: Apply Changes

Once satisfied with the dry run output:

```bash
vendor/bin/rector process
```

After applying, run tests to verify nothing broke:

```bash
php artisan test --compact
```

## Phase 5: Composer Scripts

Add scripts to `composer.json`:

```json
{
    "scripts": {
        "rector": ["vendor/bin/rector process --dry-run"],
        "rector:fix": ["vendor/bin/rector process"]
    }
}
```

After adding, run with:

```bash
composer rector
composer rector:fix
```

## Verification

After setup, verify everything works:

1. Run `composer rector` — should complete without configuration errors
2. Review the dry-run diff output for proposed changes
3. If changes look correct, apply with `composer rector:fix`
4. Run `php artisan test --compact` to ensure no regressions

## Common Pitfalls

- Not running `--dry-run` first — Rector modifies files in-place, always preview changes
- Using a Laravel set version higher than the installed Laravel version — causes errors for non-existent classes/methods
- Applying all sets at once on a large codebase — apply one set at a time and test between each
- Not running tests after applying changes — Rector can introduce subtle behavioral differences
- Forgetting to run Pint after Rector — Rector may produce code that doesn't match project style, always run `vendor/bin/pint --dirty` after
