<?php

declare(strict_types=1);

namespace Tests\Madcoders\SyliusEinvoicingPlugin\Unit\Generator;

use Madcoders\SyliusEinvoicingPlugin\Generator\OrderBasedNumberGenerator;
use PHPUnit\Framework\TestCase;
use Sylius\Component\Core\Model\OrderInterface;
use Symfony\Component\Clock\MockClock;

final class OrderBasedNumberGeneratorTest extends TestCase
{
    public function testItGeneratesANumberFromTheYearAndOrderNumber(): void
    {
        $order = $this->createStub(OrderInterface::class);
        $order->method('getNumber')->willReturn('000000042');

        $generator = new OrderBasedNumberGenerator(new MockClock('2026-07-30 12:00:00'));

        self::assertSame('EINV/2026/000000042', $generator->generate($order));
    }

    public function testItRefusesAnOrderWithoutANumber(): void
    {
        $order = $this->createStub(OrderInterface::class);
        $order->method('getNumber')->willReturn(null);

        $generator = new OrderBasedNumberGenerator(new MockClock());

        $this->expectException(\InvalidArgumentException::class);

        $generator->generate($order);
    }
}
