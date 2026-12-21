<?php

declare(strict_types=1);

namespace Brn\Cores\Kernel\Tests\Unit;

use Brn\Cores\Kernel\Contracts\BootstrapperInterface;
use Brn\Cores\Kernel\Contracts\KernelInterface;
use Brn\Cores\Kernel\Enums\KernelState;
use Brn\Cores\Kernel\Exceptions\KernelException;
use Brn\Cores\Kernel\Kernel;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class KernelTest extends TestCase
{
    public function testKernelBootsAndShutsDownInReverseOrder(): void
    {
        $events = [];
        $first = new RecordingBootstrapper('first', $events);
        $second = new RecordingBootstrapper('second', $events);
        $kernel = (new Kernel())
            ->registerBootstrapper($first)
            ->registerBootstrapper($second);

        $kernel->boot();
        self::assertSame(KernelState::RUNNING, $kernel->getState());

        $kernel->shutdown();

        self::assertSame(
            ['boot:first', 'boot:second', 'shutdown:second', 'shutdown:first'],
            $events
        );
        self::assertSame(KernelState::STOPPED, $kernel->getState());
    }

    public function testRegisteringSameBootstrapperTwiceIsIgnored(): void
    {
        $events = [];
        $bootstrapper = new RecordingBootstrapper('only', $events);
        $kernel = new Kernel();

        $kernel->registerBootstrapper($bootstrapper);
        $kernel->registerBootstrapper($bootstrapper);
        $kernel->boot();

        self::assertSame(['boot:only'], $events);
    }

    public function testCannotRegisterBootstrapperAfterBoot(): void
    {
        $events = [];
        $kernel = new Kernel();
        $kernel->boot();
        $bootstrapper = new RecordingBootstrapper('late', $events);

        $this->expectException(KernelException::class);
        $kernel->registerBootstrapper($bootstrapper);
    }

    public function testBootFailureMarksKernelFailedAndRollsBackStartedBootstrappers(): void
    {
        $events = [];
        $kernel = (new Kernel())
            ->registerBootstrapper(new RecordingBootstrapper('first', $events))
            ->registerBootstrapper(new FailingBootstrapper());

        try {
            $kernel->boot();
            self::fail('Expected the bootstrap operation to fail.');
        } catch (KernelException $exception) {
            self::assertInstanceOf(RuntimeException::class, $exception->getPrevious());
        }

        self::assertSame(['boot:first', 'shutdown:first'], $events);
        self::assertSame(KernelState::FAILED, $kernel->getState());
    }

    public function testShutdownIsIdempotentAfterSuccessfulShutdown(): void
    {
        $kernel = new Kernel();
        $kernel->boot();
        $kernel->shutdown();
        $kernel->shutdown();

        self::assertSame(KernelState::STOPPED, $kernel->getState());
    }
}

/** @internal */
final class RecordingBootstrapper implements BootstrapperInterface
{
    /** @param list<string> $events */
    public function __construct(
        private readonly string $name,
        private array &$events
    ) {}

    public function boot(KernelInterface $kernel): void
    {
        $this->events[] = 'boot:' . $this->name;
    }

    public function shutdown(KernelInterface $kernel): void
    {
        $this->events[] = 'shutdown:' . $this->name;
    }
}

/** @internal */
final class FailingBootstrapper implements BootstrapperInterface
{
    public function boot(KernelInterface $kernel): void
    {
        throw new RuntimeException('Intentional test failure.');
    }

    public function shutdown(KernelInterface $kernel): void {}
}
