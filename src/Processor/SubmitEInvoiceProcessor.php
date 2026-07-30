<?php

declare(strict_types=1);

namespace Madcoders\SyliusEinvoicingPlugin\Processor;

use Madcoders\SyliusEinvoicingPlugin\Entity\EInvoiceInterface;
use Madcoders\SyliusEinvoicingPlugin\StateMachine\EInvoiceTransitions;
use Madcoders\SyliusEinvoicingPlugin\Submission\EInvoiceSubmitterInterface;
use Psr\Clock\ClockInterface;
use Symfony\Component\Workflow\WorkflowInterface;

final readonly class SubmitEInvoiceProcessor implements SubmitEInvoiceProcessorInterface
{
    public function __construct(
        private WorkflowInterface $stateMachine,
        private EInvoiceSubmitterInterface $submitter,
        private ClockInterface $clock,
    ) {
    }

    public function process(EInvoiceInterface $eInvoice): void
    {
        if ($this->stateMachine->can($eInvoice, EInvoiceTransitions::TRANSITION_QUEUE)) {
            $this->stateMachine->apply($eInvoice, EInvoiceTransitions::TRANSITION_QUEUE);
        }

        try {
            $result = $this->submitter->submit($eInvoice);
        } catch (\Throwable $exception) {
            $eInvoice->setErrorMessage($exception->getMessage());
            $this->stateMachine->apply($eInvoice, EInvoiceTransitions::TRANSITION_FAIL);

            return;
        }

        $eInvoice->setSubmittedAt($this->clock->now());
        $this->stateMachine->apply($eInvoice, EInvoiceTransitions::TRANSITION_SUBMIT);

        if ($result->isAccepted()) {
            $eInvoice->setExternalId($result->getExternalId());
            $eInvoice->setErrorMessage(null);
            $this->stateMachine->apply($eInvoice, EInvoiceTransitions::TRANSITION_ACCEPT);

            return;
        }

        $eInvoice->setErrorMessage($result->getError());
        $this->stateMachine->apply($eInvoice, EInvoiceTransitions::TRANSITION_REJECT);
    }
}
