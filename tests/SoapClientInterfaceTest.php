<?php

namespace Meng\AsyncSoap\Tests;

use Meng\AsyncSoap\SoapClientInterface;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

final class SoapClientInterfaceTest extends TestCase
{
    public function testPublicContractRemainsAvailable(): void
    {
        self::assertTrue(interface_exists(SoapClientInterface::class));

        foreach (['__call', 'call', 'callAsync'] as $method) {
            self::assertTrue(
                (new ReflectionMethod(SoapClientInterface::class, $method))->isPublic()
            );
        }
    }
}
