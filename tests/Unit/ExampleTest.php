<?php

declare(strict_types=1);

namespace Brn\Category\Package\Tests\Unit;

use Brn\Category\Package\Example;
use PHPUnit\Framework\TestCase;

final class ExampleTest extends TestCase
{
    public function testExampleIsReady(): void
    {
        self::assertTrue((new Example())->isReady());
    }
}
