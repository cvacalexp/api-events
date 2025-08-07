<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20220225211914 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE action (id BIGINT IDENTITY NOT NULL, code NVARCHAR(3) NOT NULL, name NVARCHAR(50) NOT NULL, description NVARCHAR(200), stop_code NVARCHAR(5), created_at DATETIME2(6) NOT NULL, updated_at DATETIME2(6) NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_47CC8C9277153098 ON action (code) WHERE code IS NOT NULL');
        $this->addSql('CREATE TABLE delegation (id BIGINT IDENTITY NOT NULL, delegation_type_id BIGINT NOT NULL, location_id BIGINT NOT NULL, line_identifier NVARCHAR(10) NOT NULL, section_identifier NVARCHAR(10) NOT NULL, created_at DATETIME2(6) NOT NULL, updated_at DATETIME2(6) NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX IDX_292F436DB5224DF6 ON delegation (delegation_type_id)');
        $this->addSql('CREATE TABLE delegation_type (id BIGINT IDENTITY NOT NULL, code NVARCHAR(3) NOT NULL, name NVARCHAR(50) NOT NULL, created_at DATETIME2(6) NOT NULL, updated_at DATETIME2(6) NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_4EAFFD2B77153098 ON delegation_type (code) WHERE code IS NOT NULL');
        $this->addSql('CREATE TABLE event (id BIGINT IDENTITY NOT NULL, code NVARCHAR(3) NOT NULL, name NVARCHAR(50) NOT NULL, description NVARCHAR(200), is_stop BIT NOT NULL, created_at DATETIME2(6) NOT NULL, updated_at DATETIME2(6) NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_3BAE0AA777153098 ON event (code) WHERE code IS NOT NULL');
        $this->addSql('CREATE TABLE event_action_status (id BIGINT IDENTITY NOT NULL, event_id BIGINT NOT NULL, action_id BIGINT NOT NULL, status_id BIGINT, status_qm_id BIGINT, created_at DATETIME2(6) NOT NULL, updated_at DATETIME2(6) NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX IDX_9D69E4DB71F7E88B ON event_action_status (event_id)');
        $this->addSql('CREATE INDEX IDX_9D69E4DB9D32F035 ON event_action_status (action_id)');
        $this->addSql('CREATE INDEX IDX_9D69E4DB6BF700BD ON event_action_status (status_id)');
        $this->addSql('CREATE INDEX IDX_9D69E4DBA5865C6E ON event_action_status (status_qm_id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_9D69E4DB71F7E88B9D32F035 ON event_action_status (event_id, action_id) WHERE event_id IS NOT NULL AND action_id IS NOT NULL');
        $this->addSql('CREATE TABLE ext_translations (id INT IDENTITY NOT NULL, locale NVARCHAR(8) NOT NULL, object_class NVARCHAR(191) NOT NULL, field NVARCHAR(32) NOT NULL, foreign_key NVARCHAR(64) NOT NULL, content VARCHAR(MAX), PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX translations_lookup_idx ON ext_translations (locale, object_class, foreign_key)');
        $this->addSql('CREATE UNIQUE INDEX lookup_unique_idx ON ext_translations (locale, object_class, field, foreign_key) WHERE locale IS NOT NULL AND object_class IS NOT NULL AND field IS NOT NULL AND foreign_key IS NOT NULL');
        $this->addSql('CREATE TABLE module (id BIGINT IDENTITY NOT NULL, turn_id BIGINT, event_id BIGINT NOT NULL, action_id BIGINT NOT NULL, status_id BIGINT, company_country_id BIGINT NOT NULL, location_id BIGINT NOT NULL, installation_id BIGINT NOT NULL, system_id BIGINT NOT NULL, last_user_id BIGINT NOT NULL, start_available DATETIME2(6), available_for_turn BIT NOT NULL, token NVARCHAR(200), station_code NVARCHAR(10), extra_fields VARCHAR(MAX), created_at DATETIME2(6) NOT NULL, updated_at DATETIME2(6) NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX IDX_C2426281F4F9889 ON module (turn_id)');
        $this->addSql('CREATE INDEX IDX_C24262871F7E88B ON module (event_id)');
        $this->addSql('CREATE INDEX IDX_C2426289D32F035 ON module (action_id)');
        $this->addSql('CREATE INDEX IDX_C2426286BF700BD ON module (status_id)');
        $this->addSql('EXEC sp_addextendedproperty N\'MS_Description\', N\'(DC2Type:json)\', N\'SCHEMA\', \'dbo\', N\'TABLE\', \'module\', N\'COLUMN\', extra_fields');
        $this->addSql('CREATE TABLE module_history (id BIGINT IDENTITY NOT NULL, module_id BIGINT NOT NULL, turn_id BIGINT, event_id BIGINT NOT NULL, action_id BIGINT NOT NULL, status_id BIGINT, user_id BIGINT NOT NULL, action_begin DATETIME2(6) NOT NULL, action_finish DATETIME2(6) NOT NULL, action_success BIT NOT NULL, error_message NVARCHAR(200), extra_fields VARCHAR(MAX), created_at DATETIME2(6) NOT NULL, updated_at DATETIME2(6) NOT NULL, local_created_at DATETIME2(6) NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX IDX_8CC14E52AFC2B591 ON module_history (module_id)');
        $this->addSql('CREATE INDEX IDX_8CC14E521F4F9889 ON module_history (turn_id)');
        $this->addSql('CREATE INDEX IDX_8CC14E5271F7E88B ON module_history (event_id)');
        $this->addSql('CREATE INDEX IDX_8CC14E529D32F035 ON module_history (action_id)');
        $this->addSql('CREATE INDEX IDX_8CC14E526BF700BD ON module_history (status_id)');
        $this->addSql('EXEC sp_addextendedproperty N\'MS_Description\', N\'(DC2Type:json)\', N\'SCHEMA\', \'dbo\', N\'TABLE\', \'module_history\', N\'COLUMN\', extra_fields');
        $this->addSql('CREATE TABLE status (id BIGINT IDENTITY NOT NULL, code NVARCHAR(3) NOT NULL, name NVARCHAR(50) NOT NULL, description NVARCHAR(200), created_at DATETIME2(6) NOT NULL, updated_at DATETIME2(6) NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_7B00651C77153098 ON status (code) WHERE code IS NOT NULL');
        $this->addSql('CREATE TABLE turn (id BIGINT IDENTITY NOT NULL, delegation_id BIGINT, company_country_id BIGINT NOT NULL, location_id BIGINT NOT NULL, installation_id BIGINT NOT NULL, identifier NVARCHAR(10) NOT NULL, number NVARCHAR(5) NOT NULL, status VARCHAR(255) CHECK(status IN (\'started\', \'reannounced\', \'recalled\', \'finished\', \'canceled\', \'delegation\')), line_identifier NVARCHAR(10) NOT NULL, line_name NVARCHAR(150) NOT NULL, section_identifier NVARCHAR(10), wait_time BIGINT NOT NULL, attention_time BIGINT, extra_fields VARCHAR(MAX), created_at DATETIME2(6) NOT NULL, updated_at DATETIME2(6) NOT NULL, local_created_at DATETIME2(6) NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_2020154796901F54 ON turn (number) WHERE number IS NOT NULL');
        $this->addSql('CREATE INDEX IDX_2020154756CBBCF5 ON turn (delegation_id)');
        $this->addSql('EXEC sp_addextendedproperty N\'MS_Description\', N\'(DC2Type:TurnStatusType)\', N\'SCHEMA\', \'dbo\', N\'TABLE\', \'turn\', N\'COLUMN\', status');
        $this->addSql('EXEC sp_addextendedproperty N\'MS_Description\', N\'(DC2Type:json)\', N\'SCHEMA\', \'dbo\', N\'TABLE\', \'turn\', N\'COLUMN\', extra_fields');
        $this->addSql('ALTER TABLE delegation ADD CONSTRAINT FK_292F436DB5224DF6 FOREIGN KEY (delegation_type_id) REFERENCES delegation_type (id)');
        $this->addSql('ALTER TABLE event_action_status ADD CONSTRAINT FK_9D69E4DB71F7E88B FOREIGN KEY (event_id) REFERENCES event (id)');
        $this->addSql('ALTER TABLE event_action_status ADD CONSTRAINT FK_9D69E4DB9D32F035 FOREIGN KEY (action_id) REFERENCES action (id)');
        $this->addSql('ALTER TABLE event_action_status ADD CONSTRAINT FK_9D69E4DB6BF700BD FOREIGN KEY (status_id) REFERENCES status (id)');
        $this->addSql('ALTER TABLE event_action_status ADD CONSTRAINT FK_9D69E4DBA5865C6E FOREIGN KEY (status_qm_id) REFERENCES status (id)');
        $this->addSql('ALTER TABLE module ADD CONSTRAINT FK_C2426281F4F9889 FOREIGN KEY (turn_id) REFERENCES turn (id)');
        $this->addSql('ALTER TABLE module ADD CONSTRAINT FK_C24262871F7E88B FOREIGN KEY (event_id) REFERENCES event (id)');
        $this->addSql('ALTER TABLE module ADD CONSTRAINT FK_C2426289D32F035 FOREIGN KEY (action_id) REFERENCES action (id)');
        $this->addSql('ALTER TABLE module ADD CONSTRAINT FK_C2426286BF700BD FOREIGN KEY (status_id) REFERENCES status (id)');
        $this->addSql('ALTER TABLE module_history ADD CONSTRAINT FK_8CC14E52AFC2B591 FOREIGN KEY (module_id) REFERENCES module (id)');
        $this->addSql('ALTER TABLE module_history ADD CONSTRAINT FK_8CC14E521F4F9889 FOREIGN KEY (turn_id) REFERENCES turn (id)');
        $this->addSql('ALTER TABLE module_history ADD CONSTRAINT FK_8CC14E5271F7E88B FOREIGN KEY (event_id) REFERENCES event (id)');
        $this->addSql('ALTER TABLE module_history ADD CONSTRAINT FK_8CC14E529D32F035 FOREIGN KEY (action_id) REFERENCES action (id)');
        $this->addSql('ALTER TABLE module_history ADD CONSTRAINT FK_8CC14E526BF700BD FOREIGN KEY (status_id) REFERENCES status (id)');
        $this->addSql('ALTER TABLE turn ADD CONSTRAINT FK_2020154756CBBCF5 FOREIGN KEY (delegation_id) REFERENCES delegation (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE event_action_status DROP CONSTRAINT FK_9D69E4DB9D32F035');
        $this->addSql('ALTER TABLE module DROP CONSTRAINT FK_C2426289D32F035');
        $this->addSql('ALTER TABLE module_history DROP CONSTRAINT FK_8CC14E529D32F035');
        $this->addSql('ALTER TABLE turn DROP CONSTRAINT FK_2020154756CBBCF5');
        $this->addSql('ALTER TABLE delegation DROP CONSTRAINT FK_292F436DB5224DF6');
        $this->addSql('ALTER TABLE event_action_status DROP CONSTRAINT FK_9D69E4DB71F7E88B');
        $this->addSql('ALTER TABLE module DROP CONSTRAINT FK_C24262871F7E88B');
        $this->addSql('ALTER TABLE module_history DROP CONSTRAINT FK_8CC14E5271F7E88B');
        $this->addSql('ALTER TABLE module_history DROP CONSTRAINT FK_8CC14E52AFC2B591');
        $this->addSql('ALTER TABLE event_action_status DROP CONSTRAINT FK_9D69E4DB6BF700BD');
        $this->addSql('ALTER TABLE event_action_status DROP CONSTRAINT FK_9D69E4DBA5865C6E');
        $this->addSql('ALTER TABLE module DROP CONSTRAINT FK_C2426286BF700BD');
        $this->addSql('ALTER TABLE module_history DROP CONSTRAINT FK_8CC14E526BF700BD');
        $this->addSql('ALTER TABLE module DROP CONSTRAINT FK_C2426281F4F9889');
        $this->addSql('ALTER TABLE module_history DROP CONSTRAINT FK_8CC14E521F4F9889');
        $this->addSql('DROP TABLE action');
        $this->addSql('DROP TABLE delegation');
        $this->addSql('DROP TABLE delegation_type');
        $this->addSql('DROP TABLE event');
        $this->addSql('DROP TABLE event_action_status');
        $this->addSql('DROP TABLE ext_translations');
        $this->addSql('DROP TABLE module');
        $this->addSql('DROP TABLE module_history');
        $this->addSql('DROP TABLE status');
        $this->addSql('DROP TABLE turn');
    }
}
