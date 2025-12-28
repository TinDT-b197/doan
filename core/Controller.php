<?php
/**
 * Base Controller Class
 * All controllers extend this class
 */

class Controller
{
    protected $data = [];

    /**
     * Load a model
     */
    protected function model($model)
    {
        $modelFile = APP_PATH . 'Models/' . $model . '.php';
        if (file_exists($modelFile)) {
            require_once $modelFile;
            return new $model();
        }
        return null;
    }

    /**
     * Load a view
     */
    protected function view($view, $data = [])
    {
        // Extract data to make variables available in view
        extract($data);
        
        $viewFile = VIEW_PATH . $view . '.php';
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            die("View {$view} not found!");
        }
    }

    /**
     * Load admin view
     */
    protected function adminView($view, $data = [])
    {
        extract($data);
        
        $viewFile = ADMIN_VIEW_PATH . $view . '.php';
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            die("Admin View {$view} not found!");
        }
    }

    /**
     * Redirect to URL
     */
    protected function redirect($url)
    {
        header('Location: ' . BASE_URL . $url);
        exit;
    }

    /**
     * Redirect to admin URL
     */
    protected function adminRedirect($url)
    {
        header('Location: ' . ADMIN_URL . $url);
        exit;
    }

    /**
     * Check if user is logged in
     */
    protected function isLoggedIn()
    {
        return isset($_SESSION['user_id']);
    }

    /**
     * Check if admin is logged in
     */
    protected function isAdminLoggedIn()
    {
        return isset($_SESSION['adminname']) && isset($_SESSION['password']);
    }

    /**
     * Require login
     */
    protected function requireLogin()
    {
        if (!$this->isLoggedIn()) {
            $this->redirect('login');
        }
    }

    /**
     * Require admin login
     */
    protected function requireAdminLogin()
    {
        if (!$this->isAdminLoggedIn()) {
            $this->adminRedirect('');
        }
    }

    /**
     * Get POST data
     */
    protected function post($key = null, $default = null)
    {
        if ($key === null) {
            return $_POST;
        }
        return isset($_POST[$key]) ? $_POST[$key] : $default;
    }

    /**
     * Get GET data
     */
    protected function get($key = null, $default = null)
    {
        if ($key === null) {
            return $_GET;
        }
        return isset($_GET[$key]) ? $_GET[$key] : $default;
    }

    /**
     * Set flash message
     */
    protected function setFlash($type, $message)
    {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }

    /**
     * Get flash message
     */
    protected function getFlash()
    {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }
}
