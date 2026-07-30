@managing_e_invoices
Feature: Browsing e-invoices in the admin panel
    In order to monitor the e-invoices issued for orders
    As an Administrator
    I want to browse the e-invoices registry

    Background:
        Given the store operates on a single channel in "United States"
        And I am logged in as an administrator

    @ui
    Scenario: Opening the e-invoices registry
        When I browse e-invoices
        Then I should see the e-invoices index
