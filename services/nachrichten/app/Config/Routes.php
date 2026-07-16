<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('health', static fn () => service('response')->setJSON(['service' => 'nachrichten', 'ok' => true]));

// Nachrichten-Service (Gruppenchat) – REST-API, JSON-only.
$routes->group('api', static function ($routes) {
    $routes->get('nachrichten',  'Api\Nachrichten::index');
    $routes->post('nachrichten', 'Api\Nachrichten::create');
});
