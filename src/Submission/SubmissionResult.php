<?php

declare(strict_types=1);

namespace Madcoders\SyliusEinvoicingPlugin\Submission;

final readonly class SubmissionResult
{
    private function __construct(
        private bool $accepted,
        private ?string $externalId,
        private ?string $error,
    ) {
    }

    public static function accepted(?string $externalId = null): self
    {
        return new self(true, $externalId, null);
    }

    public static function rejected(string $error): self
    {
        return new self(false, null, $error);
    }

    public function isAccepted(): bool
    {
        return $this->accepted;
    }

    public function getExternalId(): ?string
    {
        return $this->externalId;
    }

    public function getError(): ?string
    {
        return $this->error;
    }
}
