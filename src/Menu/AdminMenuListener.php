<?php

declare(strict_types=1);

namespace Madcoders\SyliusEinvoicingPlugin\Menu;

use Sylius\Bundle\UiBundle\Menu\Event\MenuBuilderEvent;

final class AdminMenuListener
{
    public function addAdminMenuItems(MenuBuilderEvent $event): void
    {
        $menu = $event->getMenu();
        $salesMenu = $menu->getChild('sales') ?? $menu;

        $salesMenu
            ->addChild('madcoders_einvoicing_e_invoices', ['route' => 'madcoders_sylius_einvoicing_admin_e_invoice_index'])
            ->setLabel('madcoders_sylius_einvoicing.ui.e_invoices')
            ->setLabelAttribute('icon', 'tabler:file-invoice')
        ;
    }
}
