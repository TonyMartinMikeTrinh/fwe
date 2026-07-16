<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Persistenz der KI-generierten UI-Konfiguration (Tabelle ui_config).
 * Immer höchstens eine Konfiguration aktiv; alte bleiben als Historie erhalten.
 */
class UiConfigModel extends Model
{
    protected $table            = 'ui_config';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $useTimestamps    = false;

    protected $allowedFields = ['navigation', 'pages', 'is_active'];

    /**
     * Aktuell aktive Konfiguration mit dekodiertem navigation/pages – oder null.
     */
    public function aktive(): ?array
    {
        $row = $this->where('is_active', 1)->orderBy('id', 'DESC')->first();

        if ($row === null) {
            return null;
        }

        return [
            'id'         => (int) $row['id'],
            'navigation' => json_decode($row['navigation'] ?? '[]', true) ?: [],
            'pages'      => json_decode($row['pages'] ?? '[]', true) ?: [],
        ];
    }

    /**
     * Neue Konfiguration aktiv speichern, vorherige deaktivieren (Transaktion).
     */
    public function speichereAktiv(array $navigation, array $pages): int
    {
        $flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;

        $this->db->transStart();
        $this->builder()->where('is_active', 1)->update(['is_active' => 0]);
        $this->insert([
            'navigation' => json_encode($navigation, $flags),
            'pages'      => json_encode($pages, $flags),
            'is_active'  => 1,
        ]);
        $id = $this->getInsertID();
        $this->db->transComplete();

        return (int) $id;
    }

    /**
     * Alle Konfigurationen deaktivieren → Frontend fällt auf Default-UI zurück.
     */
    public function alleDeaktivieren(): void
    {
        $this->builder()->where('is_active', 1)->update(['is_active' => 0]);
    }
}
