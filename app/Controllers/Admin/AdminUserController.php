<?php
/**
 * Admin User Controller
 */

require_once APP_PATH . 'Controllers/Admin/AdminController.php';

class AdminUserController extends AdminController
{
    private $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireAdminLogin();
        $this->userModel = $this->model('UserModel');
    }

    /**
     * List users
     */
    public function index()
    {
        $data = [];
        $data['users'] = $this->userModel->getAll('ID DESC');
        $this->view('user/index', $data);
    }

    /**
     * Add user
     */
    public function add()
    {
        $data = [];
        $data['error'] = '';
        $data['success'] = '';
        
        if (isPost()) {
            $email = $this->post('email');
            
            if ($this->userModel->emailExists($email)) {
                $data['error'] = 'Email đã tồn tại!';
            } else {
                $userData = [
                    'username' => $this->post('username'),
                    'email' => $email,
                    'password' => $this->post('password'),
                    'phone' => $this->post('phone', '')
                ];
                
                $id = $this->userModel->insert($userData);
                
                if ($id) {
                    $data['success'] = 'Thêm người dùng thành công!';
                } else {
                    $data['error'] = 'Có lỗi xảy ra!';
                }
            }
        }
        
        $this->view('user/add', $data);
    }

    /**
     * Edit user
     */
    public function edit($id = null)
    {
        if (!$id) {
            $this->redirect('user');
            return;
        }
        
        $data = [];
        $data['user'] = $this->userModel->getById($id);
        $data['error'] = '';
        $data['success'] = '';
        
        if (!$data['user']) {
            $this->redirect('user');
            return;
        }
        
        if (isPost()) {
            $userData = [
                'username' => $this->post('username'),
                'email' => $this->post('email'),
                'phone' => $this->post('phone', '')
            ];
            
            // Update password if provided
            $password = $this->post('password');
            if (!empty($password)) {
                $userData['password'] = $password;
            }
            
            if ($this->userModel->update($id, $userData)) {
                $data['success'] = 'Cập nhật người dùng thành công!';
                $data['user'] = $this->userModel->getById($id);
            } else {
                $data['error'] = 'Có lỗi xảy ra!';
            }
        }
        
        $this->view('user/edit', $data);
    }

    /**
     * Delete user
     */
    public function delete($id = null)
    {
        if ($id) {
            $this->userModel->delete($id);
        }
        $this->redirect('user');
    }
}
