<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('home/podstrona1', 'Home::podstrona1');
$routes->get('home/podstrona2', 'Home::podstrona2');
$routes->get('home/podstrona3', 'Home::podstrona3');
