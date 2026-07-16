<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\UmsatzModel;
use CodeIgniter\API\ResponseTrait;

/**
 * REST-API für die Monatsumsätze (Admin-Report, Daten aus fwe.sql).
 */
class Umsaetze extends BaseController
{
    use ResponseTrait;

    /** GET /api/umsaetze — alle Umsätze chronologisch (Zahlen als int). */
    public function index()
    {
        $daten = (new UmsatzModel())->chronologisch();

        $daten = array_map(static fn ($u) => [
            'id'     => (int) $u['id'],
            'monat'  => (int) $u['monat'],
            'jahr'   => (int) $u['jahr'],
            'umsatz' => (int) $u['umsatz'],
        ], $daten);

        return $this->respond($daten);
    }
}
