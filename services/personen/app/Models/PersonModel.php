<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Personen aus dem Vorlesungs-Dump (fwe.sql).
 * Hinweis: die Spalte `id` ist im Dump nur UNIQUE, nicht AUTO_INCREMENT –
 * daher useAutoIncrement=false und ID-Vergabe über naechsteId().
 */
class PersonModel extends Model
{
    protected $table            = 'personen';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $useTimestamps    = false;

    protected $allowedFields = ['id', 'vorname', 'name', 'strasse', 'plz', 'ort', 'username'];

    protected $validationRules = [
        'vorname'  => 'permit_empty|max_length[15]',
        'name'     => 'permit_empty|max_length[20]',
        'strasse'  => 'permit_empty|max_length[40]',
        'plz'      => 'permit_empty|max_length[5]',
        'ort'      => 'permit_empty|max_length[32]',
        'username' => 'required|max_length[40]',
    ];

    protected $validationMessages = [
        'username' => ['required' => 'Benutzername ist erforderlich.'],
    ];

    /** Nächste freie ID (Dump liefert kein AUTO_INCREMENT). */
    public function naechsteId(): int
    {
        return (int) ($this->selectMax('id')->first()['id'] ?? 0) + 1;
    }

    /**
     * Paginierte, optional gefilterte Personenliste.
     * Zwei frische Builder ($this->db->table), damit Count und Daten denselben
     * Filter, aber getrennte Query-Zustände nutzen.
     *
     * @return array{daten: list<array<string,mixed>>, gesamt: int}
     */
    public function suchen(string $q, int $seite, int $proSeite): array
    {
        $filter = static function ($t) use ($q) {
            if ($q !== '') {
                $t->groupStart()
                    ->like('vorname', $q)->orLike('name', $q)
                    ->orLike('ort', $q)->orLike('username', $q)
                    ->groupEnd();
            }
            return $t;
        };

        $gesamt = $filter($this->db->table('personen'))->countAllResults();
        $daten  = $filter($this->db->table('personen'))
            ->orderBy('id', 'ASC')
            ->limit($proSeite, ($seite - 1) * $proSeite)
            ->get()->getResultArray();

        return ['daten' => $daten, 'gesamt' => (int) $gesamt];
    }
}
