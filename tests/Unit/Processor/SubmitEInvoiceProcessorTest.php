<?php

declare(strict_types=1);

namespace Tests\Madcoders\SyliusEinvoicingPlugin\Unit\Processor;

use Madcoders\SyliusEinvoicingPlugin\Entity\EInvoice;
use Madcoders\SyliusEinvoicingPlugin\Entity\EInvoiceInterface;
use Madcoders\SyliusEinvoicingPlugin\Processor\SubmitEInvoiceProcessor;
use Madcoders\SyliusEinvoicingPlugin\StateMachine\EInvoiceTransitions;
use Madcoders\SyliusEinvoicingPlugin\Submission\EInvoiceSubmitterInterface;
use Madcoders\SyliusEinvoicingPlugin\Submission\NullSubmitter;
use Madcoders\SyliusEinvoicingPlugin\Submission\SubmissionFailedException;
use Madcoders\SyliusEinvoicingPlugin\Submission\SubmissionResult;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Clock\MockClock;
use Symfony\Component\Workflow\DefinitionBuilder;
use Symfony\Component\Workflow\MarkingStore\MethodMarkingStore;
use Symfony\Component\Workflow\StateMachine;
use Symfony\Component\Workflow\Transition;
use Symfony\Component\Workflow\WorkflowInterface;

final class SubmitEInvoiceProcessorTest extends TestCase
{
    public function testANullSubmittedInvoiceEndsUpAccepted(): void
    {
        $eInvoice = new EInvoice();
        $processor = $this->createProcessor(new NullSubmitter());

        $processor->process($eInvoice);

        self::assertSame(EInvoiceInterface::STATE_ACCEPTED, $eInvoice->getState());
        self::assertNotNull($eInvoice->getSubmittedAt());
        self::assertNull($eInvoice->getErrorMessage());
    }

    public function testAnAcceptedSubmissionStoresTheExternalId(): void
    {
        $eInvoice = new EInvoice();
        $processor = $this->createProcessor($this->submitterReturning(SubmissionResult::accepted('KSEF-REF-1')));

        $processor->process($eInvoice);

        self::assertSame(EInvoiceInterface::STATE_ACCEPTED, $eInvoice->getState());
        self::assertSame('KSEF-REF-1', $eInvoice->getExternalId());
    }

    public function testARejectedSubmissionStoresTheError(): void
    {
        $eInvoice = new EInvoice();
        $processor = $this->createProcessor($this->submitterReturning(SubmissionResult::rejected('Invalid schema')));

        $processor->process($eInvoice);

        self::assertSame(EInvoiceInterface::STATE_REJECTED, $eInvoice->getState());
        self::assertSame('Invalid schema', $eInvoice->getErrorMessage());
        self::assertNull($eInvoice->getExternalId());
    }

    public function testAThrowingSubmitterMarksTheInvoiceFailed(): void
    {
        $eInvoice = new EInvoice();
        $submitter = new class() implements EInvoiceSubmitterInterface {
            public function submit(EInvoiceInterface $eInvoice): SubmissionResult
            {
                throw new SubmissionFailedException('Connection refused');
            }
        };

        $this->createProcessor($submitter)->process($eInvoice);

        self::assertSame(EInvoiceInterface::STATE_FAILED, $eInvoice->getState());
        self::assertSame('Connection refused', $eInvoice->getErrorMessage());
        self::assertNull($eInvoice->getSubmittedAt());
    }

    private function createProcessor(EInvoiceSubmitterInterface $submitter): SubmitEInvoiceProcessor
    {
        return new SubmitEInvoiceProcessor(
            $this->createStateMachine(),
            $submitter,
            new MockClock('2026-07-30 12:00:00'),
        );
    }

    private function submitterReturning(SubmissionResult $result): EInvoiceSubmitterInterface
    {
        return new class($result) implements EInvoiceSubmitterInterface {
            public function __construct(private readonly SubmissionResult $result)
            {
            }

            public function submit(EInvoiceInterface $eInvoice): SubmissionResult
            {
                return $this->result;
            }
        };
    }

    /**
     * Mirrors the madcoders_einvoicing state machine defined in config/config.yaml.
     */
    private function createStateMachine(): WorkflowInterface
    {
        $definition = (new DefinitionBuilder())
            ->addPlaces([
                EInvoiceInterface::STATE_NEW,
                EInvoiceInterface::STATE_QUEUED,
                EInvoiceInterface::STATE_SUBMITTED,
                EInvoiceInterface::STATE_ACCEPTED,
                EInvoiceInterface::STATE_REJECTED,
                EInvoiceInterface::STATE_FAILED,
            ])
            ->addTransitions([
                new Transition(EInvoiceTransitions::TRANSITION_QUEUE, EInvoiceInterface::STATE_NEW, EInvoiceInterface::STATE_QUEUED),
                new Transition(EInvoiceTransitions::TRANSITION_SUBMIT, EInvoiceInterface::STATE_QUEUED, EInvoiceInterface::STATE_SUBMITTED),
                new Transition(EInvoiceTransitions::TRANSITION_ACCEPT, EInvoiceInterface::STATE_SUBMITTED, EInvoiceInterface::STATE_ACCEPTED),
                new Transition(EInvoiceTransitions::TRANSITION_REJECT, EInvoiceInterface::STATE_SUBMITTED, EInvoiceInterface::STATE_REJECTED),
                new Transition(EInvoiceTransitions::TRANSITION_FAIL, EInvoiceInterface::STATE_NEW, EInvoiceInterface::STATE_FAILED),
                new Transition(EInvoiceTransitions::TRANSITION_FAIL, EInvoiceInterface::STATE_QUEUED, EInvoiceInterface::STATE_FAILED),
                new Transition(EInvoiceTransitions::TRANSITION_FAIL, EInvoiceInterface::STATE_SUBMITTED, EInvoiceInterface::STATE_FAILED),
                new Transition(EInvoiceTransitions::TRANSITION_REQUEUE, EInvoiceInterface::STATE_REJECTED, EInvoiceInterface::STATE_QUEUED),
                new Transition(EInvoiceTransitions::TRANSITION_REQUEUE, EInvoiceInterface::STATE_FAILED, EInvoiceInterface::STATE_QUEUED),
            ])
            ->setInitialPlaces([EInvoiceInterface::STATE_NEW])
            ->build();

        return new StateMachine(
            $definition,
            new MethodMarkingStore(true, 'state'),
            null,
            EInvoiceTransitions::GRAPH,
        );
    }
}
