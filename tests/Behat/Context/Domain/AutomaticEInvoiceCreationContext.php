<?php

declare(strict_types=1);

namespace Tests\Madcoders\SyliusEinvoicingPlugin\Behat\Context\Domain;

use Behat\Behat\Context\Context;
use Madcoders\SyliusEinvoicingPlugin\Entity\EInvoiceInterface;
use Sylius\Component\Core\Model\OrderInterface;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;
use Webmozart\Assert\Assert;

final readonly class AutomaticEInvoiceCreationContext implements Context
{
    /** @param RepositoryInterface<EInvoiceInterface> $eInvoiceRepository */
    public function __construct(private RepositoryInterface $eInvoiceRepository)
    {
    }

    /**
     * @Then an e-invoice should be generated for order :order
     */
    public function anEInvoiceShouldBeGeneratedForOrder(OrderInterface $order): void
    {
        $eInvoices = $this->eInvoiceRepository->findBy(['order' => $order]);

        Assert::count($eInvoices, 1, 'Expected exactly one e-invoice for the paid order.');
        Assert::same($eInvoices[0]->getState(), EInvoiceInterface::STATE_ACCEPTED);
        Assert::notNull($eInvoices[0]->getSubmittedAt());
    }
}
