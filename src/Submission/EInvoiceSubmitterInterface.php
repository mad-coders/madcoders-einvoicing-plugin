<?php

declare(strict_types=1);

namespace Madcoders\SyliusEinvoicingPlugin\Submission;

use Madcoders\SyliusEinvoicingPlugin\Entity\EInvoiceInterface;

/**
 * Port for external e-invoicing systems.
 *
 * The core plugin ships a NullSubmitter that keeps invoices local. Adapter
 * plugins (e.g. madcoders/sylius-einvoicing-ksef-plugin) provide a real
 * implementation and alias the madcoders_sylius_einvoicing.submitter service
 * to it.
 */
interface EInvoiceSubmitterInterface
{
    /**
     * @throws SubmissionFailedException when the external system cannot be reached
     */
    public function submit(EInvoiceInterface $eInvoice): SubmissionResult;
}
