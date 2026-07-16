<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFlugtreffen extends Migration
{
    public function up()
    {
        $this->db->query(<<<'SQL'
CREATE TABLE flugtreffen (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    titel           VARCHAR(150) NOT NULL,
    flugspot        VARCHAR(150) NOT NULL,
    region          VARCHAR(100) NOT NULL,
    datum           DATE NOT NULL,
    uhrzeit         TIME NOT NULL,
    erfahrungslevel VARCHAR(20) NOT NULL DEFAULT 'Anfänger',
    beschreibung    TEXT NULL,
    max_teilnehmer  INT NOT NULL DEFAULT 10,
    status          VARCHAR(20) NOT NULL DEFAULT 'offen',
    erstellt_am     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
SQL);
    }

    public function down()
    {
        $this->forge->dropTable('flugtreffen', true);
    }
}
