<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', static function () {
    return json_encode(['status' => 'ok', 'app' => 'Kaganga API']);
});

$routes->group('api', static function ($routes) {
    $routes->post('register', 'Auth::register');
    $routes->post('login', 'Auth::login');

    $routes->get('huruf', 'Huruf::index');
    $routes->get('kata', 'Kata::index');
    $routes->get('kalimat', 'Kalimat::index');

    $routes->get('kuis/(:segment)', 'Kuis::soal/$1');
    $routes->get('ujian', 'Kuis::ujian');

    $routes->get('skor', 'Skor::index');
    $routes->post('skor', 'Skor::create');
});
