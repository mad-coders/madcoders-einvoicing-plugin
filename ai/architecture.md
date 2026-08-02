# Architecture map - madcoders/sylius-einvoicing-plugin

Structural map of the core e-invoicing plugin. The rationale behind these structures
lives in `docs/adr-log/`; this file describes **what is where**.

## Big picture

```
Sylius app (or test application)
└── MadcodersSyliusEinvoicingPlugin
    ├── EInvoice resource  (entity + XML mapping + sylius_resource registration)
    ├── madcoders_einvoicing state machine (Symfony Workflow)
    ├── EInvoiceFactory  ->  EInvoiceNumberGenerator
    ├── Payment completed listener (enabled per channel) -> create + process once
    ├── SubmitEInvoiceProcessor
    │       └── EInvoiceSubmitterInterface   <- THE PORT (ADR-0002)
    │               └── NullSubmitter (default; adapters override the alias)
    └── Admin UI: grid + resource route + menu entry
```

## Domain and lifecycle

- `src/Entity/EInvoice(.Interface).php` - the resource. Fields: `number` (unique),
  `state`, `order` (ManyToOne, required, cascade delete), `channel` (optional),
  `createdAt`, `submittedAt`, `externalId` (reference assigned by the external system),
  `errorMessage`.
- `src/StateMachine/EInvoiceTransitions.php` - graph name + transition constants.
  States live on `EInvoiceInterface` (`STATE_*`). Graph (ADR-0004):
  `new -> queued -> submitted -> accepted|rejected`, `* -> failed`,
  `rejected|failed -> queued` (requeue).
- Workflow config: `config/config.yaml` under `framework.workflows.madcoders_einvoicing`.
- `CreateEInvoiceOnPaymentCompletedSubscriber` listens to the Sylius payment workflow and
  creates one e-invoice per order when its channel code is listed in `enabled_channels`.
  A unique database constraint on `order_id` backs the repository idempotency check.

## Services (config/services.xml, ADR-0005)

| Service id | Class | Purpose |
| :--- | :--- | :--- |
| `madcoders_sylius_einvoicing.generator.e_invoice_number` | `OrderBasedNumberGenerator` | `EINV/<year>/<order#>` numbers |
| `madcoders_sylius_einvoicing.custom_factory.e_invoice` | `EInvoiceFactory` | decorates the resource factory; `createForOrder()` |
| `madcoders_sylius_einvoicing.submitter` | `NullSubmitter` | the port's default; adapters re-alias this id |
| `madcoders_sylius_einvoicing.processor.submit_e_invoice` | `SubmitEInvoiceProcessor` | lifecycle orchestration |
| `madcoders_sylius_einvoicing.subscriber.create_e_invoice_on_payment_completed` | `CreateEInvoiceOnPaymentCompletedSubscriber` | automatic creation after payment |
| `madcoders_sylius_einvoicing.listener.admin_menu` | `AdminMenuListener` | admin menu entry under "sales" |

Each service has an interface-FQCN alias for autowired consumption.

## Persistence (ADR-0003)

- XML mapping: `config/doctrine/model/EInvoice.orm.xml`, registered by a
  `DoctrineOrmMappingsPass` in the plugin class; table `madcoders_einvoicing_e_invoice`.
- Relations target Sylius **interfaces** (resolve target entities).
- Migrations: `src/Migrations/` (`DoctrineMigrations` namespace), prepended by the
  extension.

## Admin UI

- Grid `madcoders_sylius_einvoicing_admin_e_invoice` (`config/config.yaml`): number,
  order number, state, createdAt; number filter.
- Route `madcoders_sylius_einvoicing_admin_e_invoice_index`
  (`config/routes/admin.yaml`, `sylius.resource` type, index only, prefix
  `/%sylius_admin.path_name%`).
- Translations: `translations/messages.{en,pl}.yaml` under
  `madcoders_sylius_einvoicing.ui.*`.

## Tests

- `tests/Unit/` - PHPUnit unit suite (entity defaults, number generator, submission
  result, processor against a real in-memory state machine mirroring the config graph).
- `tests/Behat/` - contexts + pages; suite `madcoders_einvoicing_admin` in
  `tests/Behat/Resources/suites.yml`; features in `features/`.
- `tests/TestApplication/` - app-level overrides for the `sylius/test-application`
  kernel (bundle registration, plugin config/routes import, entity overrides).

## Extension points for adapters

1. Implement `Madcoders\SyliusEinvoicingPlugin\Submission\EInvoiceSubmitterInterface`.
2. Alias `madcoders_sylius_einvoicing.submitter` to the implementation.
3. Signal outcomes via `SubmissionResult::accepted(?string $externalId)` /
   `SubmissionResult::rejected(string $error)` / throw `SubmissionFailedException`.
