<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AntwortModel;
use App\Models\AufgabeModel;
use App\Models\StationModel;
use App\Models\TeilnehmerModel;

class Dashboard extends BaseController
{
    public function index()
    {
        return view('admin/dashboard', [
            'anzahlStationen'  => (new StationModel())->countAllResults(),
            'anzahlAufgaben'   => (new AufgabeModel())->countAllResults(),
            'anzahlTeilnehmer' => (new TeilnehmerModel())->countAllResults(),
            'anzahlAntworten'  => (new AntwortModel())->countAllResults(),
        ]);
    }
}
