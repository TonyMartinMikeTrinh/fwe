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
}
