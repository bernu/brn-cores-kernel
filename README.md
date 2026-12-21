# BRN Package

> Template repository for independently versioned BRN Composer packages.

## Package identity

Before using this repository as a package, replace all template placeholders:

- Composer package name: `brn/category-package`
- Root namespace: `Brn\\Category\\Package`
- Description and repository URLs
- Example class and test
- Copyright holder/year in `LICENSE`, if required by your organization

### Core profile

Use this profile for packages under `/brn/cores/`.

Example:

- Composer name: `brn/cores-kernel`
- Namespace: `Brn\\Cores\\Kernel`
- Source mapping: `Brn\\Cores\\Kernel\\` => `src/`

Core dependency rule: Kernel must not depend on other BRN packages. Other Core packages may depend on Kernel. Core packages must not depend on Business packages.

### Business profile

Use this profile for packages under `/brn/business/`.

Example:

- Composer name: `brn/business-inventory`
- Namespace: `Brn\\Business\\Inventory`
- Source mapping: `Brn\\Business\\Inventory\\` => `src/`

Business packages may depend on Core packages when required. Avoid circular dependencies and keep cross-package integration behind contracts, services, or events.

## Requirements

- PHP 8.2 or newer within the `^8.2` constraint
- Composer 2
- PHPUnit 10.5
- PHPStan 2.x
- PHP-CS-Fixer 3.x

CodeIgniter 4 is intentionally not a default dependency. Add `codeigniter4/framework` only when this package directly integrates with CI4 APIs.

## Installation

```bash
composer install
```

When initializing a newly created package repository for the first time, resolve dependencies and create the lock file:

```bash
composer update
```

Commit `composer.lock` to this package repository for reproducible development and CI. Downstream Composer consumers resolve library dependencies according to their own dependency graph; a library's lock file does not pin versions for consumers.

## Usage

Replace the example class with the package's public API. Example:

```php
use Brn\\Category\\Package\\Example;

$example = new Example();
```

Update this section to document the actual package API.

## Development

```bash
composer test
composer analyse
composer cs-check
```

Apply formatting fixes:

```bash
composer cs-fix
```

Run all checks locally before pushing changes. CI runs on PHP 8.2, 8.3, and 8.4.

## Testing

- Unit tests belong in `tests/Unit`.
- Integration tests belong in `tests/Integration`.
- Keep tests independent from external services where practical.

## Documentation

Put package-specific documentation in `docs/` and link it here.

## License

MIT. See [LICENSE](LICENSE).
