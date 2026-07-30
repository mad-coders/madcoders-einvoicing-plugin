<?php

declare(strict_types=1);

namespace Madcoders\SyliusEinvoicingPlugin\Submission;

use Madcoders\SyliusEinvoicingPlugin\Entity\EInvoiceInterface;

/**
 * Default submitter used when no external adapter is installed.
 *
 * Accepts every invoice without contacting any external system, so the plugin
 * is fully functional standalone: invoices are generated and stored locally.
 */
final class NullSubmitter implements EInvoiceSubmitterInterface
{
    public function submit(EInvoiceInterface $eInvoice): SubmissionResult
    {
        return SubmissionResult::accepted();
    }
}
