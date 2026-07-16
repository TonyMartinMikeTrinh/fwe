<?php

/**
 * Framework-freier Selbsttest der UI-Konfig-Validierung (sicherheitsrelevant:
 * hier wird die Gemini-/Frontend-Antwort geprüft, bevor sie gespeichert wird).
 *
 * Ausführen:  php sql/validate_selftest.php
 */

require __DIR__ . '/../app/Libraries/UiConfigValidator.php';

use App\Libraries\UiConfigValidator;

$fehler = 0;
function muss(bool $bedingung, string $label): void
{
    global $fehler;
    echo ($bedingung ? '  ok   ' : '  FAIL ') . $label . "\n";
    if (! $bedingung) {
        $fehler++;
    }
}

$gueltig = [
    'navigation' => [['id' => 'home', 'label' => 'Start', 'path' => '/']],
    'pages'      => [['id' => 'home', 'path' => '/', 'html' => '<h1>Hallo</h1>', 'css' => '', 'js' => '']],
];

muss(UiConfigValidator::pruefe($gueltig) === null, 'gültige Konfiguration → null');
muss(is_string(UiConfigValidator::pruefe('kein array')), 'Nicht-Array → Fehler');
muss(is_string(UiConfigValidator::pruefe(['pages' => [['id' => 'x', 'path' => '/x', 'html' => 'y']]])), 'fehlende navigation → Fehler');
muss(is_string(UiConfigValidator::pruefe(['navigation' => [], 'pages' => []])), 'leere pages → Fehler');
muss(is_string(UiConfigValidator::pruefe(['navigation' => [], 'pages' => [['id' => 'x', 'path' => '/x']]])), 'page ohne html → Fehler');
muss(is_string(UiConfigValidator::pruefe(['navigation' => [], 'pages' => [['id' => 'x', 'path' => 'x', 'html' => 'y']]])), 'path ohne führenden / → Fehler');
muss(is_string(UiConfigValidator::pruefe(['navigation' => [['label' => 'ohne path']], 'pages' => [['id' => 'x', 'path' => '/x', 'html' => 'y']]])), 'navigation ohne path → Fehler');

if ($fehler > 0) {
    echo "\n{$fehler} Check(s) fehlgeschlagen\n";
    exit(1);
}
echo "\nOK: alle Validierungs-Checks bestanden\n";
