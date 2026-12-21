<?php

declare(strict_types=1);

namespace Brn\Cores\Kernel\Contracts;

use Brn\Cores\Kernel\Enums\KernelState;

interface KernelInterface
{
    public function registerBootstrapper(BootstrapperInterface $bootstrapper): self;

    public function boot(): void;

    public function shutdown(): void;

    public function getState(): KernelState;
}
