<?php

namespace App\Controllers;

use App\Models\AdminModel;

/**
 * EINMAL-SETUP-CONTROLLER
 * Nach dem Erstellen des ersten Admins LÖSCHEN oder Route entfernen!
 *
 * Aufruf: /setup-admin?benutzername=admin&passwort=admin123&secret=stadtrallye-init
 */
class Setup extends BaseController
{
    private const SECRET = 'stadtrallye-init';

    public function admin()
    {
        $secret       = $this->request->getGet('secret');
        $benutzername = $this->request->getGet('benutzername');
        $passwort     = $this->request->getGet('passwort');

        if ($secret !== self::SECRET) {
            return 'Zugriff verweigert. ?secret= fehlt oder ist falsch.';
        }

        if (! $benutzername || ! $passwort) {
            return 'Bitte ?benutzername=...&passwort=... in der URL angeben.';
        }

        $model = new AdminModel();

        if ($model->findeByBenutzername($benutzername)) {
            return "Admin '{$benutzername}' existiert bereits.";
        }

        $model->insert([
            'benutzername'  => $benutzername,
            'passwort_hash' => password_hash($passwort, PASSWORD_DEFAULT),
        ]);

        return "Admin '{$benutzername}' angelegt. Bitte diesen Controller jetzt entfernen!";
    }

    /**
     * EINMAL-IMPORT des Vorlesungs-Dumps (sql/fwe.sql -> Tabellen personen + umsaetze).
     * Bequemer als phpMyAdmin; idempotent (alte Tabellen werden vorher verworfen).
     *
     * Aufruf einmalig im Browser: /setup-fwe?secret=stadtrallye-init
     */
    public function fwe()
    {
        if ($this->request->getGet('secret') !== self::SECRET) {
            return 'Zugriff verweigert. Bitte ?secret=stadtrallye-init an die URL anhängen.';
        }

        $sql = @file_get_contents(ROOTPATH . 'sql/fwe.sql');
        if ($sql === false) {
            return 'sql/fwe.sql nicht gefunden – liegt der Ordner sql/ auf dem Server?';
        }

        $db = \Config\Database::connect();

        // Idempotent: alte Tabellen weg (Dump enthält kein DROP).
        $db->query('DROP TABLE IF EXISTS personen');
        $db->query('DROP TABLE IF EXISTS umsaetze');

        // Der Dump besteht aus vielen Statements -> mysqli::multi_query nutzen.
        $mysqli = $db->connID;
        $mysqli->multi_query($sql);
        while ($mysqli->more_results() && $mysqli->next_result()) {
            // restliche Ergebnismengen abarbeiten
        }

        $personen = $db->table('personen')->countAllResults();
        $umsaetze = $db->table('umsaetze')->countAllResults();

        return "fwe-Import OK: {$personen} Personen, {$umsaetze} Umsätze eingespielt."
            . ' Du kannst diese Route jetzt wieder entfernen.';
    }
}
