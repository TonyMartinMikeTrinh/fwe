<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Startseite
$routes->get('/', 'Home::index');

// Auth (Teilnehmer)
$routes->get('registrieren',  'Auth::registrieren');
$routes->post('registrieren', 'Auth::doRegistrieren');
$routes->get('login',         'Auth::login');
$routes->post('login',        'Auth::doLogin');
$routes->get('logout',        'Auth::logout');

// Geschützter Teilnehmer-Bereich
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('stationen',         'Stationen::index');
    $routes->get('station/(:num)',    'Stationen::show/$1');
    $routes->post('antwort/(:num)',   'Stationen::antwort/$1');
});

// Leaderboard (öffentlich sichtbar)
$routes->get('leaderboard', 'Leaderboard::index');

// Admin-Bereich
$routes->group('admin', static function ($routes) {
    $routes->get('login',  'Admin\Auth::login');
    $routes->post('login', 'Admin\Auth::doLogin');
    $routes->get('logout', 'Admin\Auth::logout');

    $routes->group('', ['filter' => 'admin'], static function ($routes) {
        $routes->get('dashboard',    'Admin\Dashboard::index');

        // Stationen-CRUD
        $routes->get('stationen',                    'Admin\Stationen::index');
        $routes->get('stationen/neu',                'Admin\Stationen::neu');
        $routes->post('stationen/speichern',         'Admin\Stationen::speichern');
        $routes->get('stationen/bearbeiten/(:num)',  'Admin\Stationen::bearbeiten/$1');
        $routes->post('stationen/update/(:num)',     'Admin\Stationen::update/$1');
        $routes->get('stationen/loeschen/(:num)',    'Admin\Stationen::loeschen/$1');
        $routes->get('stationen/toggle/(:num)',      'Admin\Stationen::toggle/$1');

        // Aufgaben-CRUD
        $routes->get('aufgaben',                    'Admin\Aufgaben::index');
        $routes->get('aufgaben/neu',                'Admin\Aufgaben::neu');
        $routes->post('aufgaben/speichern',         'Admin\Aufgaben::speichern');
        $routes->get('aufgaben/bearbeiten/(:num)',  'Admin\Aufgaben::bearbeiten/$1');
        $routes->post('aufgaben/update/(:num)',     'Admin\Aufgaben::update/$1');
        $routes->get('aufgaben/loeschen/(:num)',    'Admin\Aufgaben::loeschen/$1');

        // Teilnehmer
        $routes->get('teilnehmer',                  'Admin\Teilnehmer::index');
        $routes->get('teilnehmer/loeschen/(:num)',  'Admin\Teilnehmer::loeschen/$1');

        // Antworten
        $routes->get('antworten', 'Admin\Antworten::index');
    });
});

// ── Gateway-API: Dynamic-UI-Schicht (Gemini + persistierte UI-Konfiguration) ──
// Die Domänen (flugtreffen, nachrichten, personen, umsaetze) sind eigene
// Microservices unter services/* – siehe FLIGHTMEET_PLAN.md.
$routes->group('api', static function ($routes) {
    $routes->post('login',          'Api\Auth::login');
    $routes->get('services',        'Api\GenerateUi::katalog');
    $routes->post('generate-ui',    'Api\GenerateUi::index');
    $routes->get('ui-config',        'Api\UiConfig::index');
    $routes->post('ui-config',       'Api\UiConfig::create');
    $routes->get('ui-config/verlauf', 'Api\UiConfig::verlauf');
    $routes->post('ui-config/aktiviere/(:num)', 'Api\UiConfig::aktiviere/$1');
    $routes->post('ui-config/reset', 'Api\UiConfig::reset');
    $routes->delete('ui-config',     'Api\UiConfig::reset');
});

// Tic-Tac-Toe (aus früherer Aufgabe)
$routes->get('/tictactoe', 'TicTacToe::index');

// Einmal-Setup für ersten Admin (nach Gebrauch entfernen!)
$routes->get('setup-admin', 'Setup::admin');

// Einmal-Import des Vorlesungs-Dumps (personen + umsaetze aus sql/fwe.sql)
$routes->get('setup-fwe', 'Setup::fwe');
