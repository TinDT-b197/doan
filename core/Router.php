<?php
/**
 * Router Class
 * Handles URL routing
 */

class Router
{
    private $controller = DEFAULT_CONTROLLER;
    private $action = DEFAULT_ACTION;
    private $params = [];

    public function __construct()
    {
        $this->parseUrl();
    }

    /**
     * Parse URL and set controller/action/params
     */
    private function parseUrl()
    {
        $url = $this->getUrl();
        
        if (!empty($url)) {
            $url = explode('/', $url);
            
            // Get controller
            if (isset($url[0]) && !empty($url[0])) {
                $this->controller = ucfirst(strtolower($url[0]));
                unset($url[0]);
            }
            
            // Get action
            if (isset($url[1]) && !empty($url[1])) {
                $this->action = strtolower($url[1]);
                unset($url[1]);
            }
            
            // Get params
            $this->params = $url ? array_values($url) : [];
        }
    }

    /**
     * Get URL from request
     */
    private function getUrl()
    {
        if (isset($_GET['url'])) {
            return rtrim($_GET['url'], '/');
        }
        return '';
    }

    /**
     * Dispatch to controller
     */
    public function dispatch()
    {
        $controllerName = $this->controller . 'Controller';
        $controllerFile = APP_PATH . 'Controllers/' . $controllerName . '.php';
        
        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            
            $controller = new $controllerName();
            
            if (method_exists($controller, $this->action)) {
                call_user_func_array([$controller, $this->action], $this->params);
            } else {
                $this->error404("Action '{$this->action}' not found in controller '{$controllerName}'");
            }
        } else {
            $this->error404("Controller '{$controllerName}' not found");
        }
    }

    /**
     * Show 404 error
     */
    private function error404($message = 'Page not found')
    {
        http_response_code(404);
        echo "<h1>404 - Page Not Found</h1>";
        echo "<p>{$message}</p>";
        echo "<a href='" . BASE_URL . "'>Go to Homepage</a>";
    }

    /**
     * Get current controller
     */
    public function getController()
    {
        return $this->controller;
    }

    /**
     * Get current action
     */
    public function getAction()
    {
        return $this->action;
    }

    /**
     * Get params
     */
    public function getParams()
    {
        return $this->params;
    }
}
