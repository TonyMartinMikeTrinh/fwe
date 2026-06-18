<?php

namespace App\Models;

use CodeIgniter\Model;

class TeilnehmerModel extends Model
{
    protected $table            = 'teilnehmer';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    protected $allowedFields = [
        'benutzername',
        'email',
        'passwort_hash',
        'gruppenname',
    ];

    protected $useTimestamps = false;

    protected $validationRules = [
        'benutzername' => 'required|min_length[3]|max_length[50]|is_unique[teilnehmer.benutzername]',
        'email'        => 'required|valid_email|max_length[100]|is_unique[teilnehmer.email]',
        'passwort_hash'=> 'required',
        'gruppenname'  => 'permit_empty|max_length[100]',
    ];

    protected $validationMessages = [
        'benutzername' => [
            'is_unique' => 'Dieser Benutzername ist bereits vergeben.',
            'required'  => 'Bitte einen Benutzernamen angeben.',
        ],
        'email' => [
            'is_unique'   => 'Diese E-Mail-Adresse ist bereits registriert.',
            'valid_email' => 'Bitte eine gültige E-Mail-Adresse eingeben.',
        ],
    ];

    /**
     * Findet einen Teilnehmer per Benutzername.
     */
    public function findeByBenutzername(string $benutzername): ?array
    {
        return $this->where('benutzername', $benutzername)->first();
    }
}
