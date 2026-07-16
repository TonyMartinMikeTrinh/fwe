<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePersonen extends Migration
{
    public function up()
    {
        // Schema wie im Vorlesungs-Dump sql/fwe.sql (id nur UNIQUE, nicht AUTO_INCREMENT).
        $this->db->query(<<<'SQL'
CREATE TABLE personen (
    id       INT DEFAULT NULL,
    vorname  VARCHAR(15) DEFAULT NULL,
    name     VARCHAR(20) DEFAULT NULL,
    strasse  VARCHAR(40) DEFAULT NULL,
    plz      VARCHAR(5) DEFAULT NULL,
    ort      VARCHAR(32) DEFAULT NULL,
    username VARCHAR(40) NOT NULL,
    UNIQUE KEY id (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
SQL);
    }

    public function down()
    {
        $this->forge->dropTable('personen', true);
    }
}
