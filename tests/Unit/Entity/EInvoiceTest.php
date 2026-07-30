<?php

declare(strict_types=1);

namespace Tests\Madcoders\SyliusEinvoicingPlugin\Unit\Entity;

use Madcoders\SyliusEinvoicingPlugin\Entity\EInvoice;
use Madcoders\SyliusEinvoicingPlugin\Entity\EInvoiceInterface;
use PHPUnit\Framework\TestCase;

final class EInvoiceTest extends TestCase
{
    public function testANewEInvoiceStartsInTheNewState(): void
    {
        $eInvoice = new EInvoice();

        self::assertSame(EInvoiceInterface::STATE_NEW, $eInvoice->getState());
        self::assertNull($eInvoice->getId());
        self::assertNull($eInvoice->getNumber());
        self::assertNull($eInvoice->getOrder());
        self::assertNull($eInvoice->getSubmittedAt());
        self::assertNull($eInvoice->getExternalId());
        self::assertNull($eInvoice->getErrorMessage());
    }
}
