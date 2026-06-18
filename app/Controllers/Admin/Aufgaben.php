<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AufgabeModel;
use App\Models\StationModel;

class Aufgaben extends BaseController
{
    public function index()
    {
        return view('admin/aufgaben/index', [
            'aufgaben' => (new AufgabeModel())->getMitStation(),
        ]);
    }

    public function neu()
    {
        return view('admin/aufgaben/form', [
            'aufgabe'    => null,
            'stationen'  => (new StationModel())->orderBy('reihenfolge', 'ASC')->findAll(),
            'action'     => site_url('admin/aufgaben/speichern'),
        ]);
    }

    public function speichern()
    {
        $rules = [
            'station_id'       => 'required|integer',
            'frage'            => 'required',
            'korrekte_antwort' => 'required|max_length[255]',
            'punkte'           => 'permit_empty|integer',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new AufgabeModel())->insert($this->daten());
        return redirect()->to(site_url('admin/aufgaben'))->with('success', 'Aufgabe angelegt.');
    }

    public function bearbeiten(int $id)
    {
        $aufgabe = (new AufgabeModel())->find($id);
        if (! $aufgabe) {
            return redirect()->to(site_url('admin/aufgaben'))->with('error', 'Aufgabe nicht gefunden.');
        }
        return view('admin/aufgaben/form', [
            'aufgabe'   => $aufgabe,
            'stationen' => (new StationModel())->orderBy('reihenfolge', 'ASC')->findAll(),
            'action'    => site_url('admin/aufgaben/update/' . $id),
        ]);
    }

    public function update(int $id)
    {
        $rules = [
            'station_id'       => 'required|integer',
            'frage'            => 'required',
            'korrekte_antwort' => 'required|max_length[255]',
            'punkte'           => 'permit_empty|integer',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new AufgabeModel())->update($id, $this->daten());
        return redirect()->to(site_url('admin/aufgaben'))->with('success', 'Aufgabe aktualisiert.');
    }

    public function loeschen(int $id)
    {
        (new AufgabeModel())->delete($id);
        return redirect()->to(site_url('admin/aufgaben'))->with('success', 'Aufgabe gelöscht.');
    }

    private function daten(): array
    {
        return [
            'station_id'       => (int) $this->request->getPost('station_id'),
            'frage'            => $this->request->getPost('frage'),
            'korrekte_antwort' => $this->request->getPost('korrekte_antwort'),
            'punkte'           => (int) ($this->request->getPost('punkte') ?: 10),
        ];
    }
}
