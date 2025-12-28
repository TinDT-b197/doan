<?php
/**
 * Admin Auth Controller
 */

require_once APP_PATH . 'Controllers/Admin/AdminController.php';

class AdminAuthController extends AdminController
{
    /**
     * Login page
     */
    public function index()
    {
        $this->login();
    }

    public function login()
    {
        $error = '';
        
        if (isPost()) {
            $adminname = $this->post('adminname');
            $password = $this->post('password');
            
            $db = Database::getInstance();
            $result = $db->query("SELECT * FROM login");
            $admin = $db->fetch($result);
            
            if ($admin && $admin['adminname'] == $adminname && $admin['password'] == $password) {
                $_SESSION['adminname'] = $adminname;
                $_SESSION['password'] = $password;
                $this->redirect('dashboard');
            } else {
                $error = 'Tên đăng nhập hoặc mật khẩu không đúng!';
            }
        }
        
        $this->view('auth/login', ['error' => $error]);
    }

    /**
     * Logout
     */
    public function logout()
    {
        unset($_SESSION['adminname']);
        unset($_SESSION['password']);
        $this->redirect('');
    }
}
