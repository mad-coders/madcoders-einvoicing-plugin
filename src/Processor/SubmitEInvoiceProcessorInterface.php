<?php

declare(strict_types=1);

namespace Madcoders\SyliusEinvoicingPlugin\Processor;

use Madcoders\SyliusEinvoicingPlugin\Entity\EInvoiceInterface;

interface SubmitEInvoiceProcessorInterface
{
    /**
     * Pushes an e-invoice through its submission lifecycle: queue, submit via
     * the configured submitter, then accept, reject or fail depending on the
     * outcome. State changes are applied on the entity; persisting them is the
     * caller's responsibility.
     */
    public function process(EInvoiceInterface $eInvoice): void;
}
