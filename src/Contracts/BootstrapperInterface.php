<?php

declare(strict_types=1);

namespace Brn\Cores\Kernel\Contracts;

interface BootstrapperInterface
{
    public function boot(KernelInterface $kernel): void;

    public function shutdown(KernelInterface $kernel): void;
}
