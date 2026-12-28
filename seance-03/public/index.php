<?php
session_start();

require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/actions.php';
require_once __DIR__ . '/../src/routes.php';
require_once __DIR__ . '/../src/router.php';

$methode = $_SERVER['REQUEST_METHOD'];
$chemin = chemin_courant();
$routes = routes();

repartir($methode, $chemin, $routes);
