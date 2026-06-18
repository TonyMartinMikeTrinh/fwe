<?php

namespace App\Models;

use CodeIgniter\Model;

class StationModel extends Model
{
    protected $table            = 'stationen';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;

    protected $allowedFields = [
        'name',
        'beschreibung',
        'adresse',
        'latitude',
        'longitude',
        'reihenfolge',
        'aktiv',
    ];

    protected $useTimestamps = false;

    protected $validationRules = [
        'name'         => 'required|max_length[100]',
        'beschreibung' => 'permit_empty',
        'adresse'      => 'permit_empty|max_length[200]',
        'latitude'     => 'permit_empty|decimal',
        'longitude'    => 'permit_empty|decimal',
        'reihenfolge'  => 'permit_empty|integer',
    ];

    /**
     * Holt alle aktiven Stationen sortiert nach Reihenfolge.
     */
    public function getAktive(): array
    {
        return $this->where('aktiv', 1)->orderBy('reihenfolge', 'ASC')->findAll();
    }
}
