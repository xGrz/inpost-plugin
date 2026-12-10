<?php

namespace Xgrz\InPost\Tests\Http;

use PHPUnit\Framework\TestCase;
use Xgrz\InPost\Http\Middleware\IpAddressRestrictionMiddleware;

class IpAddressRestrictionMiddlewareTest extends TestCase
{
    public function test_subnet_validation(): void
    {
        $method = new \ReflectionMethod(IpAddressRestrictionMiddleware::class, 'ipInSubnet');
        $middleware = new IpAddressRestrictionMiddleware();

        self::assertTrue($method->invoke($middleware, '192.168.1.42', '192.168.1.0/24'));
        self::assertFalse($method->invoke($middleware, '192.168.2.42', '192.168.1.0/24'));
        self::assertTrue($method->invoke($middleware, '8.8.8.8', '0.0.0.0/0'));
        self::assertFalse($method->invoke($middleware, 'invalid', '0.0.0.0/0'));
        self::assertFalse($method->invoke($middleware, '192.168.1.42', 'invalid/24'));
        self::assertFalse($method->invoke($middleware, '192.168.1.42', '192.168.1.0/33'));
        self::assertFalse($method->invoke($middleware, '192.168.1.42', '192.168.1.0/no'));
        self::assertFalse($method->invoke($middleware, '192.168.1.42', '192.168.1.0'));
    }
}