<?php
/**
 * Main Entry Point for Electro MVC Application
 * 
 * All requests are routed through this file
 */

// Load the application
require_once __DIR__ . '/../core/App.php';

// Initialize the App
$app = new App();

// Load the Router and dispatch the request
require_once __DIR__ . '/../core/Router.php';
$router = new Router();
$router->dispatch();
