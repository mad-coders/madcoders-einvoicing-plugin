<?php

declare(strict_types=1);

namespace Madcoders\SyliusEinvoicingPlugin\Factory;

use Madcoders\SyliusEinvoicingPlugin\Entity\EInvoiceInterface;
use Madcoders\SyliusEinvoicingPlugin\Generator\EInvoiceNumberGeneratorInterface;
use Sylius\Component\Core\Model\OrderInterface;
use Sylius\Resource\Factory\FactoryInterface;
use Webmozart\Assert\Assert;

final readonly class EInvoiceFactory implements EInvoiceFactoryInterface
{
    /**
     * @param FactoryInterface<EInvoiceInterface> $decoratedFactory
     */
    public function __construct(
        private FactoryInterface $decoratedFactory,
        private EInvoiceNumberGeneratorInterface $numberGenerator,
    ) {
    }

    public function createNew(): EInvoiceInterface
    {
        $eInvoice = $this->decoratedFactory->createNew();
        Assert::isInstanceOf($eInvoice, EInvoiceInterface::class);

        return $eInvoice;
    }

    public function createForOrder(OrderInterface $order): EInvoiceInterface
    {
        $eInvoice = $this->createNew();
        $eInvoice->setOrder($order);
        $eInvoice->setChannel($order->getChannel());
        $eInvoice->setNumber($this->numberGenerator->generate($order));

        return $eInvoice;
    }
}
