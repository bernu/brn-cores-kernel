# BRN Cores Kernel

Framework-agnostic application lifecycle kernel for the BRN ecosystem.

## Requirements

- PHP 8.2 or newer
- Composer 2

## Installation

```bash
composer require brn/cores-kernel
```

## Basic usage

```php
use Brn\Cores\Kernel\Contracts\BootstrapperInterface;
use Brn\Cores\Kernel\Contracts\KernelInterface;
use Brn\Cores\Kernel\Kernel;

$bootstrapper = new class implements BootstrapperInterface {
    public function boot(KernelInterface $kernel): void
    {
        // Initialize your component.
    }

    public function shutdown(KernelInterface $kernel): void
    {
        // Release resources owned by your component.
    }
};

$kernel = new Kernel();
$kernel->registerBootstrapper($bootstrapper);
$kernel->boot();

// When the application is terminating:
$kernel->shutdown();
```

## Lifecycle

`KernelState` exposes these states:

- `CREATED`: the kernel accepts bootstrapper registrations.
- `BOOTING`: bootstrap routines are executing.
- `RUNNING`: all registered bootstrappers completed successfully.
- `SHUTTING_DOWN`: shutdown routines are executing in reverse registration order.
- `STOPPED`: shutdown completed successfully.
- `FAILED`: boot or shutdown failed.

Bootstrappers are booted in registration order and shut down in reverse order. If boot fails, already-started bootstrappers are shut down in reverse order before a `KernelException` is thrown. The original exception is available through `getPrevious()`.

The same bootstrapper object is registered only once. Registration is allowed only before boot. Calling `shutdown()` after a successful shutdown is safe and has no effect.

## Development

```bash
composer install
composer test
composer analyse
composer cs:check
```

Run `composer update` when initializing this repository and commit the resulting `composer.lock`.

## License

MIT. See [LICENSE](LICENSE).
