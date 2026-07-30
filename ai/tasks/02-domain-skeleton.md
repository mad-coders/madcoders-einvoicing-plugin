# 02 - Core domain skeleton

- **Status:** Done (2026-07-30)

`EInvoice` resource (entity + interface + XML mapping + resource registration +
migration), `madcoders_einvoicing` state machine, order-based number generator,
factory decorating the resource factory, submission port (`EInvoiceSubmitterInterface`,
`SubmissionResult`, `NullSubmitter`, `SubmissionFailedException`),
`SubmitEInvoiceProcessor`, admin grid/route/menu, en+pl translations, unit tests,
Behat admin browsing feature.
