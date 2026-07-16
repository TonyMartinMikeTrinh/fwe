<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Demo-Daten für den Flugtreffen-Service (idempotent).
 * Aufruf: php spark db:seed DemoSeeder
 */
class DemoSeeder extends Seeder
{
    public function run()
    {
        if ($this->db->table('flugtreffen')->countAllResults() > 0) {
            return;
        }

        $this->db->table('flugtreffen')->insertBatch([
            ['titel' => 'Morgenthermik am Hochfelln', 'flugspot' => 'Hochfelln', 'region' => 'Chiemgau', 'datum' => '2026-07-12', 'uhrzeit' => '08:30:00', 'erfahrungslevel' => 'Fortgeschritten', 'beschreibung' => 'Frühaufsteher-Flug bei ruhiger Morgenthermik. Treffpunkt an der Talstation der Seilbahn.', 'max_teilnehmer' => 6, 'status' => 'offen'],
            ['titel' => 'Anfängertreffen Tegelberg', 'flugspot' => 'Tegelberg', 'region' => 'Allgäu', 'datum' => '2026-07-15', 'uhrzeit' => '10:00:00', 'erfahrungslevel' => 'Anfänger', 'beschreibung' => 'Entspannter Übungstag für Einsteiger mit erfahrener Begleitung am Übungshang.', 'max_teilnehmer' => 8, 'status' => 'offen'],
            ['titel' => 'XC-Flug Wasserkuppe', 'flugspot' => 'Wasserkuppe', 'region' => 'Rhön', 'datum' => '2026-07-20', 'uhrzeit' => '11:00:00', 'erfahrungslevel' => 'Profi', 'beschreibung' => 'Streckenflug-Versuch bei guter Vorhersage. Bitte GPS-Tracker und Funkgerät mitbringen.', 'max_teilnehmer' => 5, 'status' => 'voll'],
            ['titel' => 'Sonnenuntergangsflug Stubai', 'flugspot' => 'Elfer', 'region' => 'Tirol', 'datum' => '2026-07-22', 'uhrzeit' => '18:30:00', 'erfahrungslevel' => 'Fortgeschritten', 'beschreibung' => 'Ruhiger Abendflug mit Bergpanorama über dem Stubaital.', 'max_teilnehmer' => 10, 'status' => 'offen'],
            ['titel' => 'Küstensoaring Sylt', 'flugspot' => 'Rotes Kliff', 'region' => 'Nordsee', 'datum' => '2026-08-01', 'uhrzeit' => '13:00:00', 'erfahrungslevel' => 'Anfänger', 'beschreibung' => 'Soaring an der Steilküste bei stabilem Seewind. Wetterabhängig.', 'max_teilnehmer' => 4, 'status' => 'offen'],
        ]);

        $this->db->table('teilnahmen')->insertBatch([
            ['flugtreffen_id' => 1, 'pilot_name' => 'Lena Vogt'],
            ['flugtreffen_id' => 1, 'pilot_name' => 'Max Berger'],
            ['flugtreffen_id' => 2, 'pilot_name' => 'Sophie Wind'],
            ['flugtreffen_id' => 3, 'pilot_name' => 'Jonas Adler'],
            ['flugtreffen_id' => 3, 'pilot_name' => 'Mara Falk'],
            ['flugtreffen_id' => 3, 'pilot_name' => 'Tim Horn'],
            ['flugtreffen_id' => 3, 'pilot_name' => 'Eva Stark'],
            ['flugtreffen_id' => 3, 'pilot_name' => 'Nils Roth'],
        ]);
    }
}
