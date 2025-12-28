<?php
/**
 * User Controller
 */

class UserController extends Controller
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = $this->model('UserModel');
    }

    /**
     * Login page
     */
    public function login()
    {
        if ($this->isLoggedIn()) {
            $this->redirect('home');
            return;
        }
        
        $data = [];
        $data['error'] = '';
        
        if (isPost()) {
            $email = $this->post('email');
            $password = $this->post('password');
            
            $user = $this->userModel->authenticate($email, $password);
            
            if ($user) {
                $_SESSION['user_id'] = $user['ID'];
                $_SESSION['name_user'] = $user['username'];
                
                $this->redirect('home');
                return;
            } else {
                $data['error'] = t('login_error');
            }
        }
        
        $this->view('user/login', $data);
    }

    /**
     * Register page
     */
    public function register()
    {
        if ($this->isLoggedIn()) {
            $this->redirect('home');
            return;
        }
        
        $data = [];
        $data['error'] = '';
        $data['success'] = '';
        
        if (isPost()) {
            $username = $this->post('username');
            $email = $this->post('email');
            $password = $this->post('password');
            $confirmPassword = $this->post('confirm_password');
            $phone = $this->post('phone', '');
            
            // Validate
            if ($password !== $confirmPassword) {
                $data['error'] = t('password_mismatch');
            } elseif ($this->userModel->emailExists($email)) {
                $data['error'] = t('email_exists');
            } else {
                // Create user
                $userData = [
                    'username' => $username,
                    'email' => $email,
                    'password' => $password,
                    'phone' => $phone
                ];
                
                $userId = $this->userModel->register($userData);
                
                if ($userId) {
                    $data['success'] = t('register_success');
                    // Redirect to login after 2 seconds
                    header("refresh:2;url=" . BASE_URL . "user/login");
                } else {
                    $data['error'] = t('update_error');
                }
            }
        }
        
        $this->view('user/register', $data);
    }

    /**
     * Logout
     */
    public function logout()
    {
        unset($_SESSION['user_id']);
        unset($_SESSION['name_user']);
        $this->redirect('home');
    }

    /**
     * Profile page
     */
    public function profile()
    {
        $this->requireLogin();
        
        $data = [];
        $data['user'] = $this->userModel->getById($_SESSION['user_id']);
        $data['error'] = '';
        $data['success'] = '';
        
        if (isPost()) {
            $action = $this->post('action');
            
            if ($action === 'update_profile') {
                $username = $this->post('username');
                $email = $this->post('email');
                $phone = $this->post('phone', '');
                
                $updateData = [
                    'username' => $username,
                    'email' => $email,
                    'SDT' => $phone
                ];
                
                if ($this->userModel->update($_SESSION['user_id'], $updateData)) {
                    $_SESSION['name_user'] = $username;
                    $data['success'] = t('update_success');
                    $data['user'] = $this->userModel->getById($_SESSION['user_id']);
                } else {
                    $data['error'] = t('update_error');
                }
            } elseif ($action === 'change_password') {
                $oldPassword = $this->post('old_password');
                $newPassword = $this->post('new_password');
                $confirmPassword = $this->post('confirm_password');
                
                // Verify old password
                $user = $data['user'];
                if ($user['password'] !== $oldPassword) {
                    $data['error'] = t('old_password_incorrect');
                } elseif ($newPassword !== $confirmPassword) {
                    $data['error'] = t('password_mismatch');
                } else {
                    if ($this->userModel->updatePassword($_SESSION['user_id'], $newPassword)) {
                        $data['success'] = t('password_change_success');
                    } else {
                        $data['error'] = t('update_error');
                    }
                }
            }
        }
        
        // Get user orders
        $data['orders'] = $this->userModel->getOrders($_SESSION['user_id']);
        
        $this->view('user/profile', $data);
    }

    /**
     * Orders page
     */
    public function orders()
    {
        $this->requireLogin();
        
        $data = [];
        $data['orders'] = $this->userModel->getOrders($_SESSION['user_id']);
        
        $this->view('user/orders', $data);
    }
}
