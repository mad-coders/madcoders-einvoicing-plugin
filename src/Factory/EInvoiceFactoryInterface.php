<?php

declare(strict_types=1);

namespace Madcoders\SyliusEinvoicingPlugin\Factory;

use Madcoders\SyliusEinvoicingPlugin\Entity\EInvoiceInterface;
use Sylius\Component\Core\Model\OrderInterface;
use Sylius\Resource\Factory\FactoryInterface;

/**
 * @extends FactoryInterface<EInvoiceInterface>
 */
interface EInvoiceFactoryInterface extends FactoryInterface
{
    public function createNew(): EInvoiceInterface;

    public function createForOrder(OrderInterface $order): EInvoiceInterface;
}
