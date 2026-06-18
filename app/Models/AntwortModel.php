<?php

namespace App\Models;

use CodeIgniter\Model;

class AntwortModel extends Model
{
    protected $table            = 'antworten';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;

    protected $allowedFields = [
        'teilnehmer_id',
        'aufgabe_id',
        'gegebene_antwort',
        'ist_korrekt',
        'erhaltene_punkte',
    ];

    protected $useTimestamps = false;

    /**
     * Prüft, ob ein Teilnehmer eine bestimmte Aufgabe bereits beantwortet hat.
     */
    public function hatBeantwortet(int $teilnehmerId, int $aufgabeId): bool
    {
        return $this->where('teilnehmer_id', $teilnehmerId)
                    ->where('aufgabe_id', $aufgabeId)
                    ->countAllResults() > 0;
    }

    /**
     * Holt alle Antworten eines Teilnehmers.
     */
    public function byTeilnehmer(int $teilnehmerId): array
    {
        return $this->where('teilnehmer_id', $teilnehmerId)->findAll();
    }

    /**
     * Leaderboard: Teilnehmer mit Gesamtpunkten und Anzahl gelöster Aufgaben.
     */
    public function leaderboard(): array
    {
        $db = \Config\Database::connect();

        return $db->table('teilnehmer t')
            ->select('t.id, t.benutzername, t.gruppenname,
                      COALESCE(SUM(a.erhaltene_punkte), 0) AS gesamtpunkte,
                      COALESCE(SUM(CASE WHEN a.ist_korrekt = 1 THEN 1 ELSE 0 END), 0) AS geloeste_aufgaben', false)
            ->join('antworten a', 'a.teilnehmer_id = t.id', 'left')
            ->groupBy('t.id, t.benutzername, t.gruppenname')
            ->orderBy('gesamtpunkte', 'DESC')
            ->orderBy('geloeste_aufgaben', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * Alle Antworten mit Teilnehmer- und Aufgabendaten (Admin-Übersicht).
     */
    public function alleMitDetails(): array
    {
        return $this->select('antworten.*,
                              teilnehmer.benutzername,
                              aufgaben.frage,
                              stationen.name AS station_name')
                    ->join('teilnehmer', 'teilnehmer.id = antworten.teilnehmer_id')
                    ->join('aufgaben',   'aufgaben.id = antworten.aufgabe_id')
                    ->join('stationen',  'stationen.id = aufgaben.station_id')
                    ->orderBy('antworten.beantwortet_am', 'DESC')
                    ->findAll();
    }
}
