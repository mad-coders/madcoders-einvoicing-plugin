<?php

declare(strict_types=1);

namespace Madcoders\SyliusEinvoicingPlugin\StateMachine;

final class EInvoiceTransitions
{
    public const GRAPH = 'madcoders_einvoicing';

    public const TRANSITION_QUEUE = 'queue';

    public const TRANSITION_SUBMIT = 'submit';

    public const TRANSITION_ACCEPT = 'accept';

    public const TRANSITION_REJECT = 'reject';

    public const TRANSITION_FAIL = 'fail';

    public const TRANSITION_REQUEUE = 'requeue';

    private function __construct()
    {
    }
}
