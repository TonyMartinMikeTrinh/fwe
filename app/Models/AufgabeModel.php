<?php

namespace App\Models;

use CodeIgniter\Model;

class AufgabeModel extends Model
{
    protected $table            = 'aufgaben';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;

    protected $allowedFields = [
        'station_id',
        'frage',
        'korrekte_antwort',
        'punkte',
    ];

    protected $useTimestamps = false;

    protected $validationRules = [
        'station_id'       => 'required|integer',
        'frage'            => 'required',
        'korrekte_antwort' => 'required|max_length[255]',
        'punkte'           => 'permit_empty|integer',
    ];

    /**
     * Holt alle Aufgaben zu einer Station.
     */
    public function getByStation(int $stationId): array
    {
        return $this->where('station_id', $stationId)->findAll();
    }

    /**
     * Holt alle Aufgaben mit verknüpftem Stationsnamen.
     */
    public function getMitStation(): array
    {
        return $this->select('aufgaben.*, stationen.name AS station_name')
                    ->join('stationen', 'stationen.id = aufgaben.station_id')
                    ->orderBy('stationen.reihenfolge', 'ASC')
                    ->findAll();
    }
}
