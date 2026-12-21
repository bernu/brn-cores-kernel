<?php

declare(strict_types=1);

namespace Brn\Cores\Kernel;

use Brn\Cores\Kernel\Contracts\BootstrapperInterface;
use Brn\Cores\Kernel\Contracts\KernelInterface;
use Brn\Cores\Kernel\Enums\KernelState;
use Brn\Cores\Kernel\Exceptions\KernelException;
use Throwable;

final class Kernel implements KernelInterface
{
    /** @var list<BootstrapperInterface> */
    private array $bootstrappers = [];

    /** @var list<BootstrapperInterface> */
    private array $startedBootstrappers = [];

    private KernelState $state = KernelState::CREATED;

    public function registerBootstrapper(BootstrapperInterface $bootstrapper): self
    {
        if ($this->state !== KernelState::CREATED) {
            throw KernelException::invalidState('register a bootstrapper', $this->state->value);
        }

        foreach ($this->bootstrappers as $registered) {
            if ($registered === $bootstrapper) {
                return $this;
            }
        }

        $this->bootstrappers[] = $bootstrapper;

        return $this;
    }

    public function boot(): void
    {
        if ($this->state !== KernelState::CREATED) {
            throw KernelException::invalidState('boot', $this->state->value);
        }

        $this->state = KernelState::BOOTING;

        try {
            foreach ($this->bootstrappers as $bootstrapper) {
                $bootstrapper->boot($this);
                $this->startedBootstrappers[] = $bootstrapper;
            }

            $this->state = KernelState::RUNNING;
        } catch (Throwable $exception) {
            $this->state = KernelState::FAILED;
            $this->rollbackStartedBootstrappers();

            throw KernelException::bootstrapFailed($exception);
        }
    }

    public function shutdown(): void
    {
        if ($this->state === KernelState::STOPPED) {
            return;
        }

        if ($this->state !== KernelState::RUNNING) {
            throw KernelException::invalidState('shutdown', $this->state->value);
        }

        $this->state = KernelState::SHUTTING_DOWN;
        $firstException = null;

        foreach (array_reverse($this->startedBootstrappers) as $bootstrapper) {
            try {
                $bootstrapper->shutdown($this);
            } catch (Throwable $exception) {
                $firstException ??= $exception;
            }
        }

        $this->startedBootstrappers = [];
        $this->state = $firstException === null ? KernelState::STOPPED : KernelState::FAILED;

        if ($firstException !== null) {
            throw KernelException::shutdownFailed($firstException);
        }
    }

    public function getState(): KernelState
    {
        return $this->state;
    }

    private function rollbackStartedBootstrappers(): void
    {
        foreach (array_reverse($this->startedBootstrappers) as $bootstrapper) {
            try {
                $bootstrapper->shutdown($this);
            } catch (Throwable) {
                // Preserve the original bootstrap exception.
            }
        }

        $this->startedBootstrappers = [];
    }
}
