<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260802220000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Ensure that an order has at most one e-invoice';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE UNIQUE INDEX UNIQ_9BCF3CA58D9F6D38 ON madcoders_einvoicing_e_invoice (order_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP INDEX UNIQ_9BCF3CA58D9F6D38 ON madcoders_einvoicing_e_invoice');
    }
}
