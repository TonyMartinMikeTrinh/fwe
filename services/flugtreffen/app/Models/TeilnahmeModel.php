<?php

namespace App\Models;

use CodeIgniter\Model;

class TeilnahmeModel extends Model
{
    protected $table            = 'teilnahmen';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;

    protected $allowedFields = [
        'flugtreffen_id',
        'pilot_name',
        'erstellt_am',
    ];

    protected $useTimestamps = false;

    /**
     * Alle Teilnahmen eines Flugtreffens (chronologisch).
     */
    public function byFlugtreffen(int $flugtreffenId): array
    {
        return $this->where('flugtreffen_id', $flugtreffenId)
            ->orderBy('erstellt_am', 'ASC')
            ->findAll();
    }

    /**
     * Prüft, ob ein Pilot bereits an einem Treffen teilnimmt.
     */
    public function existiert(int $flugtreffenId, string $pilotName): bool
    {
        return $this->where('flugtreffen_id', $flugtreffenId)
            ->where('pilot_name', $pilotName)
            ->countAllResults() > 0;
    }

    /**
     * Anzahl der Teilnehmer eines Flugtreffens.
     */
    public function anzahl(int $flugtreffenId): int
    {
        return $this->where('flugtreffen_id', $flugtreffenId)->countAllResults();
    }
}
