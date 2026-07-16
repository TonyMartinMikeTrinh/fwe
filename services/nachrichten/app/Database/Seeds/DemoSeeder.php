<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Demo-Nachrichten für den Chat-Service (idempotent).
 * Aufruf: php spark db:seed DemoSeeder
 */
class DemoSeeder extends Seeder
{
    public function run()
    {
        if ($this->db->table('nachrichten')->countAllResults() > 0) {
            return;
        }

        $this->db->table('nachrichten')->insertBatch([
            ['autor' => 'Lena Vogt',   'text' => 'Servus zusammen! Wer ist morgen am Hochfelln dabei?'],
            ['autor' => 'Max Berger',  'text' => 'Ich bin dabei, das Wetter sieht top aus.'],
            ['autor' => 'Sophie Wind', 'text' => 'Viel Spaß euch! Ich übe noch am Tegelberg.'],
        ]);
    }
}
