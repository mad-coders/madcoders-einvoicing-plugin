<?php

declare(strict_types=1);

namespace Tests\Madcoders\SyliusEinvoicingPlugin\Unit\Submission;

use Madcoders\SyliusEinvoicingPlugin\Submission\SubmissionResult;
use PHPUnit\Framework\TestCase;

final class SubmissionResultTest extends TestCase
{
    public function testAcceptedResultCarriesTheExternalId(): void
    {
        $result = SubmissionResult::accepted('KSEF-123');

        self::assertTrue($result->isAccepted());
        self::assertSame('KSEF-123', $result->getExternalId());
        self::assertNull($result->getError());
    }

    public function testAcceptedResultWithoutExternalId(): void
    {
        $result = SubmissionResult::accepted();

        self::assertTrue($result->isAccepted());
        self::assertNull($result->getExternalId());
    }

    public function testRejectedResultCarriesTheError(): void
    {
        $result = SubmissionResult::rejected('Invalid NIP');

        self::assertFalse($result->isAccepted());
        self::assertNull($result->getExternalId());
        self::assertSame('Invalid NIP', $result->getError());
    }
}
