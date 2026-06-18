<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\StationModel;

class Stationen extends BaseController
{
    public function index()
    {
        return view('admin/stationen/index', [
            'stationen' => (new StationModel())->orderBy('reihenfolge', 'ASC')->findAll(),
        ]);
    }

    public function neu()
    {
        return view('admin/stationen/form', [
            'station' => null,
            'action'  => site_url('admin/stationen/speichern'),
        ]);
    }

    public function speichern()
    {
        $rules = [
            'name'         => 'required|max_length[100]',
            'beschreibung' => 'permit_empty',
            'adresse'      => 'permit_empty|max_length[200]',
            'latitude'     => 'permit_empty|decimal',
            'longitude'    => 'permit_empty|decimal',
            'reihenfolge'  => 'permit_empty|integer',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new StationModel())->insert($this->daten());
        return redirect()->to(site_url('admin/stationen'))->with('success', 'Station angelegt.');
    }

    public function bearbeiten(int $id)
    {
        $station = (new StationModel())->find($id);
        if (! $station) {
            return redirect()->to(site_url('admin/stationen'))->with('error', 'Station nicht gefunden.');
        }
        return view('admin/stationen/form', [
            'station' => $station,
            'action'  => site_url('admin/stationen/update/' . $id),
        ]);
    }

    public function update(int $id)
    {
        $rules = [
            'name'         => 'required|max_length[100]',
            'beschreibung' => 'permit_empty',
            'adresse'      => 'permit_empty|max_length[200]',
            'latitude'     => 'permit_empty|decimal',
            'longitude'    => 'permit_empty|decimal',
            'reihenfolge'  => 'permit_empty|integer',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new StationModel())->update($id, $this->daten());
        return redirect()->to(site_url('admin/stationen'))->with('success', 'Station aktualisiert.');
    }

    public function loeschen(int $id)
    {
        (new StationModel())->delete($id);
        return redirect()->to(site_url('admin/stationen'))->with('success', 'Station gelöscht.');
    }

    public function toggle(int $id)
    {
        $model   = new StationModel();
        $station = $model->find($id);
        if ($station) {
            $model->update($id, ['aktiv' => $station['aktiv'] ? 0 : 1]);
        }
        return redirect()->to(site_url('admin/stationen'));
    }

    /**
     * Form-Daten aufbereiten.
     */
    private function daten(): array
    {
        return [
            'name'         => $this->request->getPost('name'),
            'beschreibung' => $this->request->getPost('beschreibung'),
            'adresse'      => $this->request->getPost('adresse'),
            'latitude'     => $this->request->getPost('latitude')  ?: null,
            'longitude'    => $this->request->getPost('longitude') ?: null,
            'reihenfolge'  => (int) $this->request->getPost('reihenfolge'),
            'aktiv'        => $this->request->getPost('aktiv') ? 1 : 0,
        ];
    }
}
