<?php

namespace Xgrz\InPost\Tests\Facades;

use Illuminate\Support\Collection;
use PHPUnit\Framework\TestCase;
use Xgrz\InPost\DTOs\Point;

class PointDtoTest extends TestCase
{
    public function test_partial_data_initializes_all_properties(): void
    {
        $point = new Point(['name' => 'TEST']);

        self::assertSame('TEST', $point->name);
        self::assertNull($point->status);
        self::assertNull($point->latitude);
        self::assertFalse($point->isMachine());
        foreach ((new \ReflectionClass($point))->getProperties() as $property) {
            self::assertTrue($property->isInitialized($point));
        }
    }
}