<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('health', static fn () => service('response')->setJSON(['service' => 'personen', 'ok' => true]));

// Personen-Service – REST-API, JSON-only.
$routes->group('api', static function ($routes) {
    $routes->get('personen',           'Api\Personen::index');
    $routes->post('personen',          'Api\Personen::create');
    $routes->put('personen/(:num)',    'Api\Personen::update/$1');
    $routes->delete('personen/(:num)', 'Api\Personen::delete/$1');
});
