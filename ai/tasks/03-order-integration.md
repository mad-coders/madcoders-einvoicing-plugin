# 03 - Automatic invoice creation on order payment

- **Status:** Planned

Listen to the Sylius order/payment lifecycle (payment `completed`) and create + process
an e-invoice automatically, guarded by a per-channel enable flag. Includes: channel
configuration resource or settings, event subscriber, idempotency (one invoice per
order unless requeued), Behat coverage for the automatic flow.
