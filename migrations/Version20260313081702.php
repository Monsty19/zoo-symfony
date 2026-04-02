<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260313081702 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE animal (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, date_naissance DATE NOT NULL, date_deces DATE DEFAULT NULL, genre VARCHAR(255) NOT NULL, espece_id INT DEFAULT NULL, enclos_id INT DEFAULT NULL, INDEX IDX_6AAB231F2D191E7A (espece_id), INDEX IDX_6AAB231FB1C0859 (enclos_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE date_transfert (id INT AUTO_INCREMENT NOT NULL, date DATETIME DEFAULT NULL, animal_id INT DEFAULT NULL, enclos_id INT DEFAULT NULL, INDEX IDX_21389F0F8E962C16 (animal_id), INDEX IDX_21389F0FB1C0859 (enclos_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE enclos (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, superficie DOUBLE PRECISION NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE enclos_espece (enclos_id INT NOT NULL, espece_id INT NOT NULL, INDEX IDX_1BDEC554B1C0859 (enclos_id), INDEX IDX_1BDEC5542D191E7A (espece_id), PRIMARY KEY (enclos_id, espece_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE espece (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE espece_espece (espece_source INT NOT NULL, espece_target INT NOT NULL, INDEX IDX_1E886BFE40A0B53C (espece_source), INDEX IDX_1E886BFE5945E5B3 (espece_target), PRIMARY KEY (espece_source, espece_target)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE soignant (id INT AUTO_INCREMENT NOT NULL, matricule VARCHAR(255) NOT NULL, prenom VARCHAR(255) NOT NULL, tel VARCHAR(255) NOT NULL, adresse VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE soignant_espece (soignant_id INT NOT NULL, espece_id INT NOT NULL, INDEX IDX_2AD653BC453B4D3C (soignant_id), INDEX IDX_2AD653BC2D191E7A (espece_id), PRIMARY KEY (soignant_id, espece_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE animal ADD CONSTRAINT FK_6AAB231F2D191E7A FOREIGN KEY (espece_id) REFERENCES espece (id)');
        $this->addSql('ALTER TABLE animal ADD CONSTRAINT FK_6AAB231FB1C0859 FOREIGN KEY (enclos_id) REFERENCES enclos (id)');
        $this->addSql('ALTER TABLE date_transfert ADD CONSTRAINT FK_21389F0F8E962C16 FOREIGN KEY (animal_id) REFERENCES animal (id)');
        $this->addSql('ALTER TABLE date_transfert ADD CONSTRAINT FK_21389F0FB1C0859 FOREIGN KEY (enclos_id) REFERENCES enclos (id)');
        $this->addSql('ALTER TABLE enclos_espece ADD CONSTRAINT FK_1BDEC554B1C0859 FOREIGN KEY (enclos_id) REFERENCES enclos (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE enclos_espece ADD CONSTRAINT FK_1BDEC5542D191E7A FOREIGN KEY (espece_id) REFERENCES espece (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE espece_espece ADD CONSTRAINT FK_1E886BFE40A0B53C FOREIGN KEY (espece_source) REFERENCES espece (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE espece_espece ADD CONSTRAINT FK_1E886BFE5945E5B3 FOREIGN KEY (espece_target) REFERENCES espece (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE soignant_espece ADD CONSTRAINT FK_2AD653BC453B4D3C FOREIGN KEY (soignant_id) REFERENCES soignant (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE soignant_espece ADD CONSTRAINT FK_2AD653BC2D191E7A FOREIGN KEY (espece_id) REFERENCES espece (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE animal DROP FOREIGN KEY FK_6AAB231F2D191E7A');
        $this->addSql('ALTER TABLE animal DROP FOREIGN KEY FK_6AAB231FB1C0859');
        $this->addSql('ALTER TABLE date_transfert DROP FOREIGN KEY FK_21389F0F8E962C16');
        $this->addSql('ALTER TABLE date_transfert DROP FOREIGN KEY FK_21389F0FB1C0859');
        $this->addSql('ALTER TABLE enclos_espece DROP FOREIGN KEY FK_1BDEC554B1C0859');
        $this->addSql('ALTER TABLE enclos_espece DROP FOREIGN KEY FK_1BDEC5542D191E7A');
        $this->addSql('ALTER TABLE espece_espece DROP FOREIGN KEY FK_1E886BFE40A0B53C');
        $this->addSql('ALTER TABLE espece_espece DROP FOREIGN KEY FK_1E886BFE5945E5B3');
        $this->addSql('ALTER TABLE soignant_espece DROP FOREIGN KEY FK_2AD653BC453B4D3C');
        $this->addSql('ALTER TABLE soignant_espece DROP FOREIGN KEY FK_2AD653BC2D191E7A');
        $this->addSql('DROP TABLE animal');
        $this->addSql('DROP TABLE date_transfert');
        $this->addSql('DROP TABLE enclos');
        $this->addSql('DROP TABLE enclos_espece');
        $this->addSql('DROP TABLE espece');
        $this->addSql('DROP TABLE espece_espece');
        $this->addSql('DROP TABLE soignant');
        $this->addSql('DROP TABLE soignant_espece');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
