<?php
/**
 * Admin Router Class
 */

class AdminRouter
{
    private $controller = 'Dashboard';
    private $action = 'index';
    private $params = [];

    public function __construct()
    {
        $this->parseUrl();
    }

    private function parseUrl()
    {
        $url = $this->getUrl();
        
        if (!empty($url)) {
            $url = explode('/', $url);
            
            if (isset($url[0]) && !empty($url[0])) {
                $this->controller = ucfirst(strtolower($url[0]));
                unset($url[0]);
            }
            
            if (isset($url[1]) && !empty($url[1])) {
                $this->action = strtolower($url[1]);
                unset($url[1]);
            }
            
            $this->params = $url ? array_values($url) : [];
        }
    }

    private function getUrl()
    {
        if (isset($_GET['url'])) {
            return rtrim($_GET['url'], '/');
        }
        return '';
    }

    public function dispatch()
    {
        $controllerName = 'Admin' . $this->controller . 'Controller';
        $controllerFile = APP_PATH . 'Controllers/Admin/' . $controllerName . '.php';
        
        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            
            $controller = new $controllerName();
            
            if (method_exists($controller, $this->action)) {
                call_user_func_array([$controller, $this->action], $this->params);
            } else {
                $this->error404("Action '{$this->action}' not found");
            }
        } else {
            $this->error404("Controller '{$controllerName}' not found");
        }
    }

    private function error404($message = 'Page not found')
    {
        http_response_code(404);
        echo "<h1>404 - Page Not Found</h1>";
        echo "<p>{$message}</p>";
        echo "<a href='" . ADMIN_URL . "'>Go to Admin Dashboard</a>";
    }
}
