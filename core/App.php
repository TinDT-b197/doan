<?php
/**
 * Main Application Class
 * Bootstrap the MVC application
 */

class App
{
    public function __construct()
    {
        $this->init();
    }

    /**
     * Initialize the application
     */
    private function init()
    {
        // Define ROOT_PATH first
        define('ROOT_PATH', dirname(__DIR__) . DIRECTORY_SEPARATOR);
        
        // Load configuration
        require_once ROOT_PATH . 'config/config.php';
        
        // Load core classes
        require_once CORE_PATH . 'Database.php';
        require_once CORE_PATH . 'Model.php';
        require_once CORE_PATH . 'Controller.php';
        require_once CORE_PATH . 'Router.php';
        
        // Load helpers
        require_once APP_PATH . 'Helpers/functions.php';
    }

    /**
     * Run the application
     */
    public function run()
    {
        $router = new Router();
        $router->dispatch();
    }
}
