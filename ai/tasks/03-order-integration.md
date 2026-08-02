# 03 - Automatic invoice creation on order payment

- **Status:** Done (2026-08-02)

Listen to the Sylius order/payment lifecycle (payment `completed`) and create + process
an e-invoice automatically, guarded by a per-channel enable flag. Includes: channel
settings (`enabled_channels`), workflow event listener, database-backed idempotency (one
invoice per order), unit tests and Behat coverage for the automatic flow.
