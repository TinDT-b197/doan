<?php
/**
 * Admin Base Controller
 */

class AdminController extends Controller
{
    public function __construct()
    {
        // Check admin login
        if (!$this->isAdminLoggedIn()) {
            // Allow login page
            $url = isset($_GET['url']) ? $_GET['url'] : '';
            if ($url !== '' && $url !== 'auth/login') {
                header('Location: ' . ADMIN_URL);
                exit;
            }
        }
    }

    /**
     * Load admin view
     */
    protected function view($view, $data = [])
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
     * Redirect in admin
     */
    protected function redirect($url = '')
    {
        header('Location: ' . ADMIN_URL . $url);
        exit;
    }
}
