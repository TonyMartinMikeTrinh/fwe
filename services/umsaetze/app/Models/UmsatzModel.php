<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Monatsumsätze aus dem Vorlesungs-Dump (fwe.sql). Nur lesend (Admin-Report).
 */
class UmsatzModel extends Model
{
    protected $table            = 'umsaetze';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    protected $allowedFields = ['monat', 'jahr', 'umsatz'];

    /** Alle Umsätze chronologisch. */
    public function chronologisch(): array
    {
        return $this->orderBy('jahr', 'ASC')->orderBy('monat', 'ASC')->findAll();
    }
}
