<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUmsaetze extends Migration
{
    public function up()
    {
        $this->db->query(<<<'SQL'
CREATE TABLE umsaetze (
    id     INT AUTO_INCREMENT PRIMARY KEY,
    monat  INT NOT NULL,
    jahr   INT NOT NULL,
    umsatz INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
SQL);
    }

    public function down()
    {
        $this->forge->dropTable('umsaetze', true);
    }
}
