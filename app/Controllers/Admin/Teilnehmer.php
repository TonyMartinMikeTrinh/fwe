<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TeilnehmerModel;

class Teilnehmer extends BaseController
{
    public function index()
    {
        return view('admin/teilnehmer/index', [
            'teilnehmer' => (new TeilnehmerModel())->orderBy('registriert_am', 'DESC')->findAll(),
        ]);
    }

    public function loeschen(int $id)
    {
        (new TeilnehmerModel())->delete($id);
        return redirect()->to(site_url('admin/teilnehmer'))->with('success', 'Teilnehmer gelöscht.');
    }
}
