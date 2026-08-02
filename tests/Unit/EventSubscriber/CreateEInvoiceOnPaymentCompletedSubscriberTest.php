<?php

declare(strict_types=1);

namespace Tests\Madcoders\SyliusEinvoicingPlugin\Unit\EventSubscriber;

use Doctrine\Persistence\ObjectManager;
use Madcoders\SyliusEinvoicingPlugin\Entity\EInvoiceInterface;
use Madcoders\SyliusEinvoicingPlugin\EventSubscriber\CreateEInvoiceOnPaymentCompletedSubscriber;
use Madcoders\SyliusEinvoicingPlugin\Factory\EInvoiceFactoryInterface;
use Madcoders\SyliusEinvoicingPlugin\Processor\SubmitEInvoiceProcessorInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Sylius\Component\Core\Model\ChannelInterface;
use Sylius\Component\Core\Model\OrderInterface;
use Sylius\Component\Core\Model\PaymentInterface;
use Sylius\Component\Payment\PaymentTransitions;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;
use Symfony\Component\Workflow\Event\CompletedEvent;
use Symfony\Component\Workflow\Marking;

final class CreateEInvoiceOnPaymentCompletedSubscriberTest extends TestCase
{
    private RepositoryInterface&MockObject $eInvoiceRepository;

    private EInvoiceFactoryInterface&MockObject $eInvoiceFactory;

    private SubmitEInvoiceProcessorInterface&MockObject $submitEInvoiceProcessor;

    private ObjectManager&MockObject $eInvoiceManager;

    protected function setUp(): void
    {
        $this->eInvoiceRepository = $this->createMock(RepositoryInterface::class);
        $this->eInvoiceFactory = $this->createMock(EInvoiceFactoryInterface::class);
        $this->submitEInvoiceProcessor = $this->createMock(SubmitEInvoiceProcessorInterface::class);
        $this->eInvoiceManager = $this->createMock(ObjectManager::class);
    }

    public function testItSubscribesToPaymentCompletion(): void
    {
        self::assertSame(
            ['__invoke', 50],
            CreateEInvoiceOnPaymentCompletedSubscriber::getSubscribedEvents()[sprintf(
                'workflow.%s.completed.%s',
                PaymentTransitions::GRAPH,
                PaymentTransitions::TRANSITION_COMPLETE,
            )],
        );
    }

    public function testItCreatesAndProcessesAnEInvoiceForAnEnabledChannel(): void
    {
        $order = $this->orderInChannel('WEB');
        $eInvoice = $this->createMock(EInvoiceInterface::class);

        $this->eInvoiceRepository->expects(self::once())->method('findOneBy')->with(['order' => $order])->willReturn(null);
        $this->eInvoiceFactory->expects(self::once())->method('createForOrder')->with($order)->willReturn($eInvoice);
        $this->eInvoiceRepository->expects(self::once())->method('add')->with($eInvoice);
        $this->submitEInvoiceProcessor->expects(self::once())->method('process')->with($eInvoice);
        $this->eInvoiceManager->expects(self::once())->method('flush');

        $this->subscriber(['WEB'])($this->completedEventFor($order));
    }

    public function testItDoesNothingForADisabledChannel(): void
    {
        $order = $this->orderInChannel('MOBILE');

        $this->eInvoiceRepository->expects(self::never())->method('findOneBy');
        $this->eInvoiceFactory->expects(self::never())->method('createForOrder');
        $this->submitEInvoiceProcessor->expects(self::never())->method('process');
        $this->eInvoiceManager->expects(self::never())->method('flush');

        $this->subscriber(['WEB'])($this->completedEventFor($order));
    }

    public function testItDoesNotCreateASecondEInvoiceForTheSameOrder(): void
    {
        $order = $this->orderInChannel('WEB');
        $existingEInvoice = $this->createMock(EInvoiceInterface::class);

        $this->eInvoiceRepository->expects(self::once())->method('findOneBy')->with(['order' => $order])->willReturn($existingEInvoice);
        $this->eInvoiceFactory->expects(self::never())->method('createForOrder');
        $this->submitEInvoiceProcessor->expects(self::never())->method('process');
        $this->eInvoiceManager->expects(self::never())->method('flush');

        $this->subscriber(['WEB'])($this->completedEventFor($order));
    }

    /** @param list<string> $enabledChannelCodes */
    private function subscriber(array $enabledChannelCodes): CreateEInvoiceOnPaymentCompletedSubscriber
    {
        return new CreateEInvoiceOnPaymentCompletedSubscriber(
            $this->eInvoiceRepository,
            $this->eInvoiceFactory,
            $this->submitEInvoiceProcessor,
            $this->eInvoiceManager,
            $enabledChannelCodes,
        );
    }

    private function orderInChannel(string $channelCode): OrderInterface
    {
        $channel = $this->createMock(ChannelInterface::class);
        $channel->method('getCode')->willReturn($channelCode);

        $order = $this->createMock(OrderInterface::class);
        $order->method('getChannel')->willReturn($channel);

        return $order;
    }

    private function completedEventFor(OrderInterface $order): CompletedEvent
    {
        $payment = $this->createMock(PaymentInterface::class);
        $payment->method('getOrder')->willReturn($order);

        return new CompletedEvent($payment, new Marking());
    }
}
