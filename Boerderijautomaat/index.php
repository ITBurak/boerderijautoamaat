<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'config/database.php';
require_once 'routes.php';
require_once __DIR__ . '/app/functions.php';

session_start();

$url = isset($_GET['url']) ? $_GET['url'] : '/';

$route = new Route();
$route->handle($url);
