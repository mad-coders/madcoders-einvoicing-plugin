<?php

declare(strict_types=1);

namespace Madcoders\SyliusEinvoicingPlugin\EventSubscriber;

use Doctrine\Persistence\ObjectManager;
use Madcoders\SyliusEinvoicingPlugin\Entity\EInvoiceInterface;
use Madcoders\SyliusEinvoicingPlugin\Factory\EInvoiceFactoryInterface;
use Madcoders\SyliusEinvoicingPlugin\Processor\SubmitEInvoiceProcessorInterface;
use Sylius\Component\Core\Model\ChannelInterface;
use Sylius\Component\Core\Model\OrderInterface;
use Sylius\Component\Core\Model\PaymentInterface;
use Sylius\Component\Payment\PaymentTransitions;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Workflow\Event\CompletedEvent;
use Webmozart\Assert\Assert;

final readonly class CreateEInvoiceOnPaymentCompletedSubscriber implements EventSubscriberInterface
{
    /**
     * @param RepositoryInterface<EInvoiceInterface> $eInvoiceRepository
     * @param list<string> $enabledChannelCodes
     */
    public function __construct(
        private RepositoryInterface $eInvoiceRepository,
        private EInvoiceFactoryInterface $eInvoiceFactory,
        private SubmitEInvoiceProcessorInterface $submitEInvoiceProcessor,
        private ObjectManager $eInvoiceManager,
        private array $enabledChannelCodes,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            sprintf(
                'workflow.%s.completed.%s',
                PaymentTransitions::GRAPH,
                PaymentTransitions::TRANSITION_COMPLETE,
            ) => ['__invoke', 50],
        ];
    }

    public function __invoke(CompletedEvent $event): void
    {
        $payment = $event->getSubject();
        Assert::isInstanceOf($payment, PaymentInterface::class);

        $order = $payment->getOrder();
        Assert::isInstanceOf($order, OrderInterface::class);

        if (!$this->isEnabledFor($order->getChannel())) {
            return;
        }

        if (null !== $this->eInvoiceRepository->findOneBy(['order' => $order])) {
            return;
        }

        $eInvoice = $this->eInvoiceFactory->createForOrder($order);
        $this->eInvoiceRepository->add($eInvoice);
        $this->submitEInvoiceProcessor->process($eInvoice);
        $this->eInvoiceManager->flush();
    }

    private function isEnabledFor(?ChannelInterface $channel): bool
    {
        if (null === $channel) {
            return false;
        }

        $channelCode = $channel->getCode();

        return null !== $channelCode && in_array($channelCode, $this->enabledChannelCodes, true);
    }
}
