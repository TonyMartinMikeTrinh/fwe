<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Libraries\UiConfigValidator;
use App\Models\UiConfigModel;
use CodeIgniter\API\ResponseTrait;

/**
 * REST-API für die persistierte, geräteübergreifende UI-Konfiguration.
 * GET liefert die aktive Konfiguration, POST speichert eine neue (aktiv),
 * reset() setzt alle inaktiv (Frontend fällt auf Default-UI zurück).
 */
class UiConfig extends BaseController
{
    use ResponseTrait;

    /**
     * GET /api/ui-config — aktive Konfiguration oder leere Struktur.
     */
    public function index()
    {
        $config = (new UiConfigModel())->aktive();

        // Leere Struktur statt null → eindeutige Antwort; Frontend wertet
        // fehlende pages als „keine aktive Konfiguration" (Default-Modus).
        return $this->respond($config ?? ['navigation' => [], 'pages' => []]);
    }

    /**
     * POST /api/ui-config — generierte Konfiguration aktiv speichern.
     */
    public function create()
    {
        $body   = $this->request->getJSON(true);
        $fehler = UiConfigValidator::pruefe($body);

        if ($fehler !== null) {
            return $this->failValidationErrors($fehler);
        }

        $id = (new UiConfigModel())->speichereAktiv($body['navigation'], $body['pages']);

        return $this->respondCreated(['id' => $id, 'is_active' => true]);
    }

    /**
     * POST /api/ui-config/reset & DELETE /api/ui-config — auf Default zurücksetzen.
     */
    public function reset()
    {
        (new UiConfigModel())->alleDeaktivieren();

        return $this->respond(['ok' => true]);
    }

    /**
     * GET /api/ui-config/verlauf — alle früher gespeicherten UIs (Historie).
     */
    public function verlauf()
    {
        return $this->respond((new UiConfigModel())->verlauf());
    }

    /**
     * POST /api/ui-config/aktiviere/(:num) — eine frühere UI wieder aktivieren.
     */
    public function aktiviere($id = null)
    {
        if (! (new UiConfigModel())->aktiviere((int) $id)) {
            return $this->failNotFound('Konfiguration nicht gefunden.');
        }

        return $this->respond(['ok' => true, 'id' => (int) $id]);
    }
}
