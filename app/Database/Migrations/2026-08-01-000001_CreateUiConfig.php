<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUiConfig extends Migration
{
    public function up()
    {
        $this->db->query(<<<'SQL'
CREATE TABLE ui_config (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    navigation JSON,
    pages      JSON,
    is_active  BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
SQL);
    }

    public function down()
    {
        $this->forge->dropTable('ui_config', true);
    }
}
