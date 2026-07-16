<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\FlugtreffenModel;
use App\Models\TeilnahmeModel;
use CodeIgniter\API\ResponseTrait;

/**
 * REST-API für Flugtreffen (FlightMeet, Übungsblatt 3).
 * Liefert/empfängt JSON, wird vom React-Frontend konsumiert.
 */
class Flugtreffen extends BaseController
{
    use ResponseTrait;

    /**
     * GET /api/flugtreffen — Liste aller Flugtreffen inkl. Teilnehmerzahl.
     */
    public function index()
    {
        $model   = new FlugtreffenModel();
        $treffen = array_map([$this, 'aufbereiten'], $model->mitTeilnehmerzahl());

        return $this->respond($treffen);
    }

    /**
     * GET /api/gruppen — regionale Gruppen (Aggregation der Flugtreffen).
     * Serverseitiges Pendant zur GruppenPage im Frontend, damit externe Apps
     * die Gruppen-Ansicht als JSON bekommen.
     */
    public function gruppen()
    {
        $gruppen = [];

        foreach ((new FlugtreffenModel())->mitTeilnehmerzahl() as $t) {
            $region = $t['region'];
            $gruppen[$region] ??= ['region' => $region, 'treffen' => 0, 'piloten' => 0];
            $gruppen[$region]['treffen']++;
            $gruppen[$region]['piloten'] += (int) ($t['teilnehmer_anzahl'] ?? 0);
        }

        ksort($gruppen);

        return $this->respond(array_values($gruppen));
    }

    /**
     * GET /api/flugtreffen/(:num) — Detail inkl. Teilnehmerliste.
     */
    public function show($id = null)
    {
        $treffen = (new FlugtreffenModel())->findeMitAnzahl((int) $id);

        if ($treffen === null) {
            return $this->failNotFound('Flugtreffen nicht gefunden.');
        }

        return $this->respond($this->detailDaten((int) $id));
    }

    /**
     * POST /api/flugtreffen — Neues Flugtreffen anlegen.
     */
    public function create()
    {
        $model = new FlugtreffenModel();
        $daten = $this->request->getJSON(true) ?? [];

        if (! $model->insert($daten)) {
            return $this->failValidationErrors($model->errors());
        }

        return $this->respondCreated($this->detailDaten($model->getInsertID()));
    }

    /**
     * POST /api/flugtreffen/(:num)/teilnehmen — Teilnahme hinzufügen.
     */
    public function teilnehmen($id = null)
    {
        $id      = (int) $id;
        $treffen = (new FlugtreffenModel())->findeMitAnzahl($id);

        if ($treffen === null) {
            return $this->failNotFound('Flugtreffen nicht gefunden.');
        }

        $name = $this->pilotName();
        if ($name === '') {
            return $this->failValidationErrors(['pilot_name' => 'Pilotenname erforderlich.']);
        }

        $teilnahmeModel = new TeilnahmeModel();

        if ($teilnahmeModel->existiert($id, $name)) {
            return $this->fail('Du nimmst an diesem Treffen bereits teil.', 409);
        }

        if ((int) $treffen['teilnehmer_anzahl'] >= (int) $treffen['max_teilnehmer']) {
            return $this->fail('Dieses Flugtreffen ist bereits voll.', 409);
        }

        $teilnahmeModel->insert([
            'flugtreffen_id' => $id,
            'pilot_name'     => $name,
        ]);

        $this->statusAktualisieren($id);

        return $this->respond($this->detailDaten($id));
    }

    /**
     * DELETE /api/flugtreffen/(:num)/teilnehmen — Teilnahme zurücknehmen.
     */
    public function absagen($id = null)
    {
        $id   = (int) $id;
        $name = $this->pilotName();

        if ($name === '') {
            return $this->failValidationErrors(['pilot_name' => 'Pilotenname erforderlich.']);
        }

        (new TeilnahmeModel())
            ->where('flugtreffen_id', $id)
            ->where('pilot_name', $name)
            ->delete();

        $this->statusAktualisieren($id);

        return $this->respond($this->detailDaten($id));
    }

    /**
     * Pilotenname aus dem JSON-Body lesen.
     */
    private function pilotName(): string
    {
        $body = $this->request->getJSON(true) ?? [];

        return trim((string) ($body['pilot_name'] ?? ''));
    }

    /**
     * Detaildaten (Treffen + Teilnehmerliste) zusammenstellen.
     */
    private function detailDaten(int $id): array
    {
        $daten               = $this->aufbereiten((new FlugtreffenModel())->findeMitAnzahl($id));
        $daten['teilnehmer'] = array_column((new TeilnahmeModel())->byFlugtreffen($id), 'pilot_name');

        return $daten;
    }

    /**
     * Setzt den Status abhängig von der Teilnehmerzahl (sofern nicht abgesagt).
     */
    private function statusAktualisieren(int $id): void
    {
        $model   = new FlugtreffenModel();
        $treffen = $model->findeMitAnzahl($id);

        if ($treffen === null || $treffen['status'] === 'abgesagt') {
            return;
        }

        $neu = (int) $treffen['teilnehmer_anzahl'] >= (int) $treffen['max_teilnehmer'] ? 'voll' : 'offen';
        if ($neu !== $treffen['status']) {
            $model->update($id, ['status' => $neu]);
        }
    }

    /**
     * Typen aufbereiten (Zahlen als int, abgeleitetes "voll"-Flag).
     */
    private function aufbereiten(array $t): array
    {
        $t['id']                = (int) $t['id'];
        $t['max_teilnehmer']    = (int) $t['max_teilnehmer'];
        $t['teilnehmer_anzahl'] = (int) ($t['teilnehmer_anzahl'] ?? 0);
        $t['voll']              = $t['teilnehmer_anzahl'] >= $t['max_teilnehmer'];

        return $t;
    }
}
