<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateNachrichten extends Migration
{
    public function up()
    {
        $this->db->query(<<<'SQL'
CREATE TABLE nachrichten (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    autor       VARCHAR(100) NOT NULL,
    text        TEXT NOT NULL,
    erstellt_am DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
SQL);
    }

    public function down()
    {
        $this->forge->dropTable('nachrichten', true);
    }
}
