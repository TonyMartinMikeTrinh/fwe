<?php

namespace App\Libraries;

/**
 * Serverseitige Validierung einer generierten UI-Konfiguration.
 *
 * Bewusst ohne Framework-Basis (kein extends) und ohne Abhaengigkeiten, damit
 * die Logik in sql/validate_selftest.php auch ohne CI-Bootstrap testbar ist.
 * Einzige Validierungsstelle - wird von GenerateUi (Gemini-Antwort pruefen) und
 * UiConfig::create (eingehende Konfiguration pruefen) gemeinsam genutzt.
 */
class UiConfigValidator
{
    /**
     * Prueft die Konfiguration gegen das erwartete {navigation, pages}-Format.
     *
     * @return string|null Fehlermeldung oder null, wenn gueltig.
     */
    public static function pruefe(mixed $data): ?string
    {
        if (! is_array($data)) {
            return 'Konfiguration ist kein JSON-Objekt.';
        }

        if (! isset($data['navigation']) || ! self::istListe($data['navigation'])) {
            return "'navigation' fehlt oder ist keine Liste.";
        }

        if (! isset($data['pages']) || ! self::istListe($data['pages']) || $data['pages'] === []) {
            return "'pages' fehlt, ist keine Liste oder ist leer.";
        }

        foreach ($data['pages'] as $i => $page) {
            if (! is_array($page)) {
                return "Seite #{$i} ist kein Objekt.";
            }
            foreach (['id', 'path', 'html'] as $feld) {
                if (! isset($page[$feld]) || ! is_string($page[$feld]) || $page[$feld] === '') {
                    return "Seite #{$i}: Pflichtfeld '{$feld}' fehlt oder ist leer.";
                }
            }
            if ($page['path'][0] !== '/') {
                return "Seite #{$i}: 'path' muss mit / beginnen.";
            }
        }

        foreach ($data['navigation'] as $i => $eintrag) {
            if (! is_array($eintrag) || ! isset($eintrag['label'], $eintrag['path'])) {
                return "Navigationseintrag #{$i}: 'label' oder 'path' fehlt.";
            }
        }

        return null;
    }

    private static function istListe(mixed $v): bool
    {
        return is_array($v) && ($v === [] || array_is_list($v));
    }
}
