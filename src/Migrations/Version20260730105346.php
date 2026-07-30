<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260730105346 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create the madcoders_einvoicing_e_invoice table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE madcoders_einvoicing_e_invoice (id INT AUTO_INCREMENT NOT NULL, order_id INT NOT NULL, channel_id INT DEFAULT NULL, number VARCHAR(64) NOT NULL, state VARCHAR(32) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', submitted_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', external_id VARCHAR(255) DEFAULT NULL, error_message LONGTEXT DEFAULT NULL, UNIQUE INDEX UNIQ_E292973C96901F54 (number), INDEX IDX_E292973C8D9F6D38 (order_id), INDEX IDX_E292973C72F5A1AA (channel_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET UTF8 COLLATE `UTF8_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE madcoders_einvoicing_e_invoice ADD CONSTRAINT FK_E292973C8D9F6D38 FOREIGN KEY (order_id) REFERENCES sylius_order (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE madcoders_einvoicing_e_invoice ADD CONSTRAINT FK_E292973C72F5A1AA FOREIGN KEY (channel_id) REFERENCES sylius_channel (id) ON DELETE SET NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE madcoders_einvoicing_e_invoice DROP FOREIGN KEY FK_E292973C8D9F6D38');
        $this->addSql('ALTER TABLE madcoders_einvoicing_e_invoice DROP FOREIGN KEY FK_E292973C72F5A1AA');
        $this->addSql('DROP TABLE madcoders_einvoicing_e_invoice');
    }
}
