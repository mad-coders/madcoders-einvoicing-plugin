# 0003 - EInvoice via the Sylius resource model with XML Doctrine mapping

- **Status:** Accepted
- **Date:** 2026-07-30

## Context

The plugin persists e-invoices and exposes them through Sylius admin tooling (grids,
resource routing). Sylius resources need a model class, an interface, and Doctrine
mapping. Mapping can be attributes on the entity or XML kept beside the other config; the
RMA plugin (Sylius 1.12) standardised on XML and we keep the convention.

## Decision

- `EInvoice` is a **concrete entity** in `src/Entity/`, implementing `EInvoiceInterface`
  (which extends `Sylius\Resource\Model\ResourceInterface`). Properties are `protected`
  so applications can extend the class.
- Doctrine mapping is **XML**, in `config/doctrine/model/EInvoice.orm.xml`, registered via
  `DoctrineOrmMappingsPass::createXmlMappingDriver` in the plugin class `build()`.
- The resource is registered as `madcoders_sylius_einvoicing.e_invoice` in
  `config/config.yaml` with both `model` and `interface`; the interface registration
  gives Doctrine `resolve_target_entities` support, so relations target
  `EInvoiceInterface`.
- Relations use Sylius interfaces (`OrderInterface`, `ChannelInterface`) as
  `target-entity`, never concrete Sylius classes.
- Schema changes ship as Doctrine migrations in `src/Migrations/` (prepended by the DI
  extension via `PrependDoctrineMigrationsTrait`).

## Consequences

- Do not add mapping attributes/annotations to entities; extend the XML instead.
- Applications override the model by subclassing `EInvoice` (or implementing the
  interface) and pointing `sylius_resource.resources.madcoders_sylius_einvoicing.e_invoice.classes.model`
  at their class.
- New resources follow the same shape: interface + entity + XML mapping + resource
  registration + migration.
