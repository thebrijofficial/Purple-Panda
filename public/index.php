<?php
// Bootstrap the application
session_start();

require_once '../config/database.php';
require_once '../app/Core/Database.php';
require_once '../app/Core/Controller.php';
require_once '../app/Core/Router.php';

// Controllers
require_once '../app/Controllers/HomeController.php';
require_once '../app/Controllers/MenuController.php';
require_once '../app/Controllers/AboutController.php';
require_once '../app/Controllers/AdminController.php';
require_once '../app/Controllers/GameController.php';

// Initialize Router
$router = new Router();

// Define Routes
$router->add('', 'HomeController', 'index');
$router->add('menu', 'MenuController', 'index');
$router->add('about', 'AboutController', 'index');
$router->add('admin', 'AdminController', 'index');
$router->add('game', 'GameController', 'index');

// Dispatch
$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';
$router->dispatch($url);
