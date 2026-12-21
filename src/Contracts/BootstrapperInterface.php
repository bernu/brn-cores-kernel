<?php

declare(strict_types=1);

namespace Brn\Cores\Kernel\Contracts;

use Brn\Cores\Kernel\Contracts\KernelInterface;

interface BootstrapperInterface
{
    public function boot(KernelInterface $kernel): void;

    public function shutdown(KernelInterface $kernel): void;
}
