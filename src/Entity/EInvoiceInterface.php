<?php

declare(strict_types=1);

namespace Madcoders\SyliusEinvoicingPlugin\Entity;

use Sylius\Component\Core\Model\ChannelInterface;
use Sylius\Component\Core\Model\OrderInterface;
use Sylius\Resource\Model\ResourceInterface;

interface EInvoiceInterface extends ResourceInterface
{
    public const STATE_NEW = 'new';

    public const STATE_QUEUED = 'queued';

    public const STATE_SUBMITTED = 'submitted';

    public const STATE_ACCEPTED = 'accepted';

    public const STATE_REJECTED = 'rejected';

    public const STATE_FAILED = 'failed';

    public function getOrder(): ?OrderInterface;

    public function setOrder(?OrderInterface $order): void;

    public function getChannel(): ?ChannelInterface;

    public function setChannel(?ChannelInterface $channel): void;

    public function getNumber(): ?string;

    public function setNumber(?string $number): void;

    public function getState(): string;

    public function setState(string $state): void;

    public function getCreatedAt(): \DateTimeImmutable;

    public function getSubmittedAt(): ?\DateTimeImmutable;

    public function setSubmittedAt(?\DateTimeImmutable $submittedAt): void;

    /**
     * Identifier assigned by the external e-invoicing system (e.g. the KSeF reference number).
     */
    public function getExternalId(): ?string;

    public function setExternalId(?string $externalId): void;

    public function getErrorMessage(): ?string;

    public function setErrorMessage(?string $errorMessage): void;
}
