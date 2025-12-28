<?php
/**
 * Admin Entry Point for Electro MVC Application
 * 
 * All admin requests are routed through this file
 */

// Load the application
require_once __DIR__ . '/../core/App.php';

// Initialize the App
$app = new App();

// Load the Admin Router and dispatch the request
require_once __DIR__ . '/../core/AdminRouter.php';
$router = new AdminRouter();
$router->dispatch();
