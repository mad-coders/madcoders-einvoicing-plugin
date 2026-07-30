<?php

declare(strict_types=1);

namespace Tests\Madcoders\SyliusEinvoicingPlugin\Behat\Context\Ui\Admin;

use Behat\Behat\Context\Context;
use Sylius\Behat\Page\Admin\Crud\IndexPageInterface;
use Webmozart\Assert\Assert;

final readonly class BrowsingEInvoicesContext implements Context
{
    public function __construct(private IndexPageInterface $indexPage)
    {
    }

    /**
     * @When I browse e-invoices
     */
    public function iBrowseEInvoices(): void
    {
        $this->indexPage->open();
    }

    /**
     * @Then I should see the e-invoices index
     */
    public function iShouldSeeTheEInvoicesIndex(): void
    {
        Assert::true($this->indexPage->isOpen(), 'The e-invoices admin index page is not open.');
    }
}
