<?php
/**
 * Configuration file
 */

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'ban_hang');

// URL configuration
define('BASE_URL', 'http://localhost/electro/');
define('ADMIN_URL', BASE_URL . 'admin/');

// Path configuration
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__) . DIRECTORY_SEPARATOR);
}
define('APP_PATH', ROOT_PATH . 'app' . DIRECTORY_SEPARATOR);
define('CORE_PATH', ROOT_PATH . 'core' . DIRECTORY_SEPARATOR);
define('PUBLIC_PATH', ROOT_PATH . 'public' . DIRECTORY_SEPARATOR);
define('VIEW_PATH', APP_PATH . 'Views' . DIRECTORY_SEPARATOR);
define('ADMIN_VIEW_PATH', APP_PATH . 'Views' . DIRECTORY_SEPARATOR . 'admin' . DIRECTORY_SEPARATOR);

// Site configuration
define('SITE_NAME', 'Electro');
define('DEFAULT_CONTROLLER', 'Home');
define('DEFAULT_ACTION', 'index');

// Session configuration
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Default language
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'vi';
}

// Default currency
if (!isset($_SESSION['currency'])) {
    $_SESSION['currency'] = 'VND';
}
