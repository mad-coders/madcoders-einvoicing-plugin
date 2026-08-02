@automatic_e_invoice_creation
Feature: Automatic e-invoice creation after payment
    In order to submit e-invoices without manual intervention
    As a store owner
    I want an e-invoice to be generated when an order payment is completed

    Background:
        Given the store operates on a single channel in "United States"
        And the store ships everywhere for Free
        And the store allows paying with "Cash on Delivery"
        And the store has a product "PHP T-Shirt"
        And there is a customer "john@example.com" that placed an order "#00000001"
        And the customer bought 5 "PHP T-Shirt" products
        And the customer "John Doe" addressed it to "Seaside Fwy", "90802" "Los Angeles" in the "United States" with identical billing address
        And the customer chose "Free" shipping method with "Cash on Delivery" payment

    Scenario: Generating an e-invoice when payment is completed in an enabled channel
        When this order is already paid
        Then an e-invoice should be generated for order "#00000001"
