<?php

namespace App\Models;

use CodeIgniter\Model;

class FlugtreffenModel extends Model
{
    protected $table            = 'flugtreffen';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;

    protected $allowedFields = [
        'titel',
        'flugspot',
        'region',
        'datum',
        'uhrzeit',
        'erfahrungslevel',
        'beschreibung',
        'max_teilnehmer',
        'status',
        'erstellt_am',
    ];

    protected $useTimestamps = false;

    protected $validationRules = [
        'titel'           => 'required|max_length[150]',
        'flugspot'        => 'required|max_length[150]',
        'region'          => 'required|max_length[100]',
        'datum'           => 'required|valid_date[Y-m-d]',
        'uhrzeit'         => 'required',
        'erfahrungslevel' => 'required|in_list[Anfänger,Fortgeschritten,Profi]',
        'beschreibung'    => 'permit_empty',
        'max_teilnehmer'  => 'required|is_natural_no_zero',
    ];

    protected $validationMessages = [
        'titel'           => ['required' => 'Bitte einen Titel angeben.'],
        'flugspot'        => ['required' => 'Bitte einen Flugspot angeben.'],
        'region'          => ['required' => 'Bitte eine Region angeben.'],
        'datum'           => ['required' => 'Bitte ein Datum angeben.', 'valid_date' => 'Ungültiges Datum.'],
        'uhrzeit'         => ['required' => 'Bitte eine Uhrzeit angeben.'],
        'erfahrungslevel' => ['in_list' => 'Ungültiges Erfahrungslevel.'],
        'max_teilnehmer'  => ['is_natural_no_zero' => 'Maximale Teilnehmerzahl muss größer als 0 sein.'],
    ];

    /**
     * Alle Flugtreffen inkl. aktueller Teilnehmerzahl, sortiert nach Datum/Uhrzeit.
     */
    public function mitTeilnehmerzahl(): array
    {
        return $this->select('flugtreffen.*, COUNT(teilnahmen.id) AS teilnehmer_anzahl')
            ->join('teilnahmen', 'teilnahmen.flugtreffen_id = flugtreffen.id', 'left')
            ->groupBy('flugtreffen.id')
            ->orderBy('flugtreffen.datum', 'ASC')
            ->orderBy('flugtreffen.uhrzeit', 'ASC')
            ->findAll();
    }

    /**
     * Ein einzelnes Flugtreffen inkl. Teilnehmerzahl.
     */
    public function findeMitAnzahl(int $id): ?array
    {
        return $this->select('flugtreffen.*, COUNT(teilnahmen.id) AS teilnehmer_anzahl')
            ->join('teilnahmen', 'teilnahmen.flugtreffen_id = flugtreffen.id', 'left')
            ->where('flugtreffen.id', $id)
            ->groupBy('flugtreffen.id')
            ->first();
    }
}
