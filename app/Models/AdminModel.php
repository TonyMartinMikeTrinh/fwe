<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminModel extends Model
{
    protected $table            = 'admins';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;

    protected $allowedFields = [
        'benutzername',
        'passwort_hash',
    ];

    protected $useTimestamps = false;

    public function findeByBenutzername(string $benutzername): ?array
    {
        return $this->where('benutzername', $benutzername)->first();
    }
}
