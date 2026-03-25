---
name: setup-larastan
description: "Use this skill to set up PHPStan (via Larastan) in a Laravel project. Trigger when the user asks to add static analysis, set up PHPStan, install Larastan, create phpstan.neon, or generate a PHPStan baseline. Covers: Larastan installation, phpstan.neon configuration, level 6 analysis, baseline generation, Laravel-specific rules, and Composer scripts. Do not use for runtime debugging, test writing, or code formatting."
license: MIT
metadata:
  author: reinerttomas@gmail.com
---

# Setup PHPStan (Larastan) for Laravel

## Overview

This skill sets up PHPStan static analysis in a Laravel project using Larastan — the official PHPStan wrapper that understands Laravel's magic (facades, models, relations, containers, etc.).

## Phase 1: Installation

Install Larastan and the PHPStan extension installer as dev dependencies:

```bash
composer config allow-plugins.phpstan/extension-installer true
composer require --dev larastan/larastan phpstan/extension-installer mrpunyapal/peststan
```

- Allow the `extension-installer` plugin first — Composer blocks plugins not listed in `allow-plugins` and the install will fail without this step.

- `extension-installer` automatically registers PHPStan extensions (including Larastan) — no need to manually add `includes` in `phpstan.neon`.
- `peststan` adds PHPStan rules specific to Pest tests (e.g. enforcing correct usage of `it()`, `expect()`, datasets).

## Phase 2: Configuration

Create `phpstan.neon` in the project root:

```neon
parameters:
    paths:
        - app/

    level: 6

    ignoreErrors:

    excludePaths:
```

Note: The `extension-installer` automatically loads Larastan's extension — no `includes` section needed.

### Configuration Explained

| Parameter | Purpose |
|-----------|---------|
| `paths` | Directories to analyse — start with `app/` |
| `level` | Analysis strictness 0–9, level 6 is a good balance |
| `ignoreErrors` | Patterns to suppress known false positives |
| `excludePaths` | Directories/files to skip |

### Level 6 Coverage

Level 6 checks:

- Unknown classes, functions, methods
- Wrong number of arguments
- Wrong argument types
- Wrong return types
- Missing return statements
- Properties and their types
- Type checking of expressions
- Union/intersection type handling

## Phase 3: Baseline for Existing Projects

For existing projects with legacy code, generate a baseline to track only new errors:

```bash
vendor/bin/phpstan analyse -c phpstan.neon --generate-baseline --allow-empty-baseline
```

This creates `phpstan-baseline.neon`. Include it in your config:

```neon
includes:
    - phpstan-baseline.neon

parameters:
    paths:
        - app/

    level: 6

    ignoreErrors:

    excludePaths:
```

Commit `phpstan-baseline.neon` to version control. Over time, reduce the baseline by fixing errors and regenerating it.

## Phase 4: Composer Scripts

Add scripts to `composer.json`:

```json
{
    "scripts": {
        "phpstan": ["vendor/bin/phpstan analyse -c phpstan.neon --memory-limit=1G"],
        "phpstan:baseline": ["vendor/bin/phpstan analyse -c phpstan.neon --generate-baseline --allow-empty-baseline --memory-limit=1G"]
    }
}
```

After adding, run with:

```bash
composer phpstan
composer phpstan:baseline
```

## Verification

After setup, verify everything works:

1. Run `composer phpstan` — should complete without configuration errors
2. Check output for the number of errors found
3. If too many errors on an existing project, generate baseline: `composer phpstan:baseline`

## Common Pitfalls

- Not installing `phpstan/extension-installer` — you'd need to manually include `larastan/extension.neon`
- Starting at level 9 on an existing project — use level 6 and a baseline instead
- Ignoring too many errors — defeats the purpose of static analysis
- Running without `--memory-limit` on large projects — PHPStan may run out of memory
- Adding `phpstan.neon.dist` and `phpstan.neon` both — use only one; `phpstan.neon` overrides `phpstan.neon.dist`
