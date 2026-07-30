# 04 - Asynchronous submission via Messenger

- **Status:** Planned

Dispatch submission as a Messenger message (`SubmitEInvoice` command + handler wrapping
`SubmitEInvoiceProcessor`), so slow/unavailable external systems never block checkout.
Includes retry policy mapped onto the `requeue` transition and a console command to
requeue `failed`/`rejected` invoices.
