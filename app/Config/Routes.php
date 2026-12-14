<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Todo::index');
$routes->post('/todo/store', 'Todo::store');
$routes->get('/todo/done/(:num)', 'Todo::done/$1');
$routes->get('/todo/delete/(:num)', 'Todo::delete/$1');

