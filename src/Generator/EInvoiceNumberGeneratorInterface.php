<?php

declare(strict_types=1);

namespace Madcoders\SyliusEinvoicingPlugin\Generator;

use Sylius\Component\Core\Model\OrderInterface;

interface EInvoiceNumberGeneratorInterface
{
    public function generate(OrderInterface $order): string;
}
