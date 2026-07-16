<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTeilnahmen extends Migration
{
    public function up()
    {
        $this->db->query(<<<'SQL'
CREATE TABLE teilnahmen (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    flugtreffen_id INT NOT NULL,
    pilot_name     VARCHAR(100) NOT NULL,
    erstellt_am    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_teilnahme_treffen FOREIGN KEY (flugtreffen_id)
        REFERENCES flugtreffen (id) ON DELETE CASCADE,
    UNIQUE KEY uniq_treffen_pilot (flugtreffen_id, pilot_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
SQL);
    }

    public function down()
    {
        $this->forge->dropTable('teilnahmen', true);
    }
}
