<?php
error_reporting(E_ALL);
ini_set('disable_errors', 0);
//TODO: active

require __DIR__ . '/app/init.php';

$routeExplode = explode('?', $_SERVER['REQUEST_URI']);
$route = array_filter(explode('/', $routeExplode[0]));


if (SUBFOLDER === true) {
    array_shift($route);
}

if (!route(1)) {
    $route[1] = 'index';
}

if (!file_exists(controller(route(1)))) {
    $route[2] = '404';
}

require controller(route(1));
