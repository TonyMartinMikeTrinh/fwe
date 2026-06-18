<?php

namespace App\Controllers;

use App\Models\AntwortModel;
use App\Models\AufgabeModel;
use App\Models\StationModel;

class Stationen extends BaseController
{
    /**
     * Übersicht aller aktiven Stationen.
     */
    public function index()
    {
        $stationModel = new StationModel();
        $antwortModel = new AntwortModel();

        $teilnehmerId = session()->get('teilnehmer_id');
        $beantwortet  = array_column($antwortModel->byTeilnehmer($teilnehmerId), 'aufgabe_id');

        return view('stationen/index', [
            'stationen'   => $stationModel->getAktive(),
            'beantwortet' => $beantwortet,
        ]);
    }

    /**
     * Detailansicht einer Station mit Aufgaben.
     */
    public function show(int $id)
    {
        $stationModel = new StationModel();
        $aufgabeModel = new AufgabeModel();
        $antwortModel = new AntwortModel();

        $station = $stationModel->find($id);
        if (! $station || ! $station['aktiv']) {
            return redirect()->to(site_url('stationen'))->with('error', 'Station nicht gefunden.');
        }

        $aufgaben     = $aufgabeModel->getByStation($id);
        $teilnehmerId = session()->get('teilnehmer_id');

        // beantwortete Aufgaben dieser Station ermitteln
        $beantwortet = [];
        foreach ($aufgaben as $a) {
            if ($antwortModel->hatBeantwortet($teilnehmerId, $a['id'])) {
                $row = $antwortModel
                    ->where('teilnehmer_id', $teilnehmerId)
                    ->where('aufgabe_id', $a['id'])
                    ->first();
                $beantwortet[$a['id']] = $row;
            }
        }

        return view('stationen/detail', [
            'station'     => $station,
            'aufgaben'    => $aufgaben,
            'beantwortet' => $beantwortet,
        ]);
    }

    /**
     * Antwort auf eine Aufgabe verarbeiten.
     */
    public function antwort(int $aufgabeId)
    {
        $aufgabeModel = new AufgabeModel();
        $antwortModel = new AntwortModel();

        $aufgabe = $aufgabeModel->find($aufgabeId);
        if (! $aufgabe) {
            return redirect()->to(site_url('stationen'))->with('error', 'Aufgabe nicht gefunden.');
        }

        $teilnehmerId = session()->get('teilnehmer_id');

        if ($antwortModel->hatBeantwortet($teilnehmerId, $aufgabeId)) {
            return redirect()->to(site_url('station/' . $aufgabe['station_id']))
                ->with('error', 'Diese Aufgabe wurde bereits beantwortet.');
        }

        $rules = ['antwort' => 'required|max_length[255]'];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', 'Bitte eine Antwort eingeben.');
        }

        $eingabe   = trim((string) $this->request->getPost('antwort'));
        $korrekt   = strcasecmp($eingabe, trim($aufgabe['korrekte_antwort'])) === 0;
        $punkte    = $korrekt ? (int) $aufgabe['punkte'] : 0;

        $antwortModel->insert([
            'teilnehmer_id'    => $teilnehmerId,
            'aufgabe_id'       => $aufgabeId,
            'gegebene_antwort' => $eingabe,
            'ist_korrekt'      => $korrekt ? 1 : 0,
            'erhaltene_punkte' => $punkte,
        ]);

        $msg = $korrekt
            ? "Richtig! +{$punkte} Punkte"
            : 'Leider falsch. Diese Aufgabe ist jetzt verbraucht.';

        return redirect()->to(site_url('station/' . $aufgabe['station_id']))
            ->with($korrekt ? 'success' : 'error', $msg);
    }
}
