<?php

declare(strict_types=1);

namespace Brn\Cores\Kernel\Exceptions;

use RuntimeException;
use Throwable;

final class KernelException extends RuntimeException
{
    public static function invalidState(string $operation, string $state): self
    {
        return new self(sprintf(
            'Cannot %s while the kernel is in "%s" state.',
            $operation,
            $state
        ));
    }

    public static function bootstrapFailed(Throwable $previous): self
    {
        return new self('Kernel bootstrap failed.', 0, $previous);
    }

    public static function shutdownFailed(Throwable $previous): self
    {
        return new self('Kernel shutdown failed.', 0, $previous);
    }
}
