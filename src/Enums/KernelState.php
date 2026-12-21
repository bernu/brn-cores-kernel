<?php

declare(strict_types=1);

namespace Brn\Cores\Kernel\Enums;

enum KernelState: string
{
    case CREATED = 'created';
    case BOOTING = 'booting';
    case RUNNING = 'running';
    case SHUTTING_DOWN = 'shutting_down';
    case STOPPED = 'stopped';
    case FAILED = 'failed';
}
