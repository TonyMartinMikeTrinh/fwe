<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('health', static fn () => service('response')->setJSON(['service' => 'umsaetze', 'ok' => true]));

// Umsaetze-Service (read-only Report) – REST-API, JSON-only.
$routes->group('api', static function ($routes) {
    $routes->get('umsaetze', 'Api\Umsaetze::index');
});
