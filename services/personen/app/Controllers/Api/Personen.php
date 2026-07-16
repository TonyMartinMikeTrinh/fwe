<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\PersonModel;
use CodeIgniter\API\ResponseTrait;

/**
 * REST-API für die Personen-Verwaltung (Admin-CRUD, Daten aus fwe.sql).
 */
class Personen extends BaseController
{
    use ResponseTrait;

    private const PRO_SEITE = 20;

    /** GET /api/personen?suche=&seite= — paginierte, filterbare Liste. */
    public function index()
    {
        $model = new PersonModel();
        $q     = trim((string) $this->request->getGet('suche'));
        $seite = max(1, (int) $this->request->getGet('seite'));

        $res = $model->suchen($q, $seite, self::PRO_SEITE);

        return $this->respond([
            'daten'    => $res['daten'],
            'gesamt'   => $res['gesamt'],
            'seite'    => $seite,
            'proSeite' => self::PRO_SEITE,
        ]);
    }

    /** POST /api/personen — Person anlegen (ID wird serverseitig vergeben). */
    public function create()
    {
        $model = new PersonModel();
        $daten = $this->request->getJSON(true) ?? [];
        unset($daten['id']);
        $daten['id'] = $model->naechsteId();

        if (! $model->insert($daten)) {
            return $this->failValidationErrors($model->errors());
        }

        return $this->respondCreated($model->find($daten['id']));
    }

    /** PUT /api/personen/(:num) — Person bearbeiten. */
    public function update($id = null)
    {
        $model = new PersonModel();
        $id    = (int) $id;

        if ($model->find($id) === null) {
            return $this->failNotFound('Person nicht gefunden.');
        }

        $daten = $this->request->getJSON(true) ?? [];
        unset($daten['id']);

        if (! $model->update($id, $daten)) {
            return $this->failValidationErrors($model->errors());
        }

        return $this->respond($model->find($id));
    }

    /** DELETE /api/personen/(:num) — Person löschen. */
    public function delete($id = null)
    {
        $model = new PersonModel();
        $id    = (int) $id;

        if ($model->find($id) === null) {
            return $this->failNotFound('Person nicht gefunden.');
        }

        $model->delete($id);

        return $this->respondDeleted(['id' => $id]);
    }
}
