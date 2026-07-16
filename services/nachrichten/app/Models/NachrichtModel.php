<?php

namespace App\Models;

use CodeIgniter\Model;

class NachrichtModel extends Model
{
    protected $table            = 'nachrichten';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;

    protected $allowedFields = [
        'autor',
        'text',
        'erstellt_am',
    ];

    protected $useTimestamps = false;

    protected $validationRules = [
        'autor' => 'required|max_length[100]',
        'text'  => 'required|max_length[2000]',
    ];

    protected $validationMessages = [
        'autor' => ['required' => 'Bitte einen Namen angeben.'],
        'text'  => ['required' => 'Die Nachricht darf nicht leer sein.'],
    ];

    /**
     * Alle Nachrichten in chronologischer Reihenfolge.
     */
    public function alle(): array
    {
        return $this->orderBy('erstellt_am', 'ASC')->orderBy('id', 'ASC')->findAll();
    }
}
