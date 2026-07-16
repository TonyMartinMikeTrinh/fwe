<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Health-Check (DB-frei) – belegt, dass der Service läuft.
$routes->get('health', static fn () => service('response')->setJSON(['service' => 'flugtreffen', 'ok' => true]));

// Flugtreffen-Service – REST-API, JSON-only.
$routes->group('api', static function ($routes) {
    $routes->get('gruppen',                          'Api\Flugtreffen::gruppen');
    $routes->get('flugtreffen',                      'Api\Flugtreffen::index');
    $routes->get('flugtreffen/(:num)',               'Api\Flugtreffen::show/$1');
    $routes->post('flugtreffen',                     'Api\Flugtreffen::create');
    $routes->post('flugtreffen/(:num)/teilnehmen',   'Api\Flugtreffen::teilnehmen/$1');
    $routes->delete('flugtreffen/(:num)/teilnehmen', 'Api\Flugtreffen::absagen/$1');
});
