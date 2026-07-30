<?php

declare(strict_types=1);

namespace Madcoders\SyliusEinvoicingPlugin\Generator;

use Psr\Clock\ClockInterface;
use Sylius\Component\Core\Model\OrderInterface;
use Webmozart\Assert\Assert;

/**
 * Generates e-invoice numbers in the form EINV/<year>/<order number>.
 *
 * Replace the madcoders_sylius_einvoicing.generator.e_invoice_number service
 * to plug in a different numbering scheme.
 */
final readonly class OrderBasedNumberGenerator implements EInvoiceNumberGeneratorInterface
{
    public function __construct(private ClockInterface $clock)
    {
    }

    public function generate(OrderInterface $order): string
    {
        $orderNumber = $order->getNumber();
        Assert::notNull($orderNumber, 'Cannot generate an e-invoice number for an order without a number.');

        return sprintf('EINV/%s/%s', $this->clock->now()->format('Y'), $orderNumber);
    }
}
