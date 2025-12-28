<?php
/**
 * Admin Category Controller
 */

require_once APP_PATH . 'Controllers/Admin/AdminController.php';

class AdminCategoryController extends AdminController
{
    private $categoryModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireAdminLogin();
        $this->categoryModel = $this->model('CategoryModel');
    }

    /**
     * List categories
     */
    public function index()
    {
        $data = [];
        $data['categories'] = $this->categoryModel->getWithProductCount();
        $this->view('category/index', $data);
    }

    /**
     * Add category
     */
    public function add()
    {
        $data = [];
        $data['error'] = '';
        $data['success'] = '';
        
        if (isPost()) {
            $categoryData = [
                'tendanhmuc' => $this->post('tendanhmuc')
            ];
            
            // Handle image upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $imageName = time() . '_' . $_FILES['image']['name'];
                $uploadPath = PUBLIC_PATH . 'img/' . $imageName;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                    $categoryData['image_name'] = $imageName;
                }
            }
            
            $id = $this->categoryModel->insert($categoryData);
            
            if ($id) {
                $data['success'] = 'Thêm danh mục thành công!';
            } else {
                $data['error'] = 'Có lỗi xảy ra!';
            }
        }
        
        $this->view('category/add', $data);
    }

    /**
     * Edit category
     */
    public function edit($id = null)
    {
        if (!$id) {
            $this->redirect('category');
            return;
        }
        
        $data = [];
        $data['category'] = $this->categoryModel->getById($id);
        $data['error'] = '';
        $data['success'] = '';
        
        if (!$data['category']) {
            $this->redirect('category');
            return;
        }
        
        if (isPost()) {
            $categoryData = [
                'tendanhmuc' => $this->post('tendanhmuc')
            ];
            
            // Handle image upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $imageName = time() . '_' . $_FILES['image']['name'];
                $uploadPath = PUBLIC_PATH . 'img/' . $imageName;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                    $categoryData['image_name'] = $imageName;
                }
            }
            
            if ($this->categoryModel->update($id, $categoryData)) {
                $data['success'] = 'Cập nhật danh mục thành công!';
                $data['category'] = $this->categoryModel->getById($id);
            } else {
                $data['error'] = 'Có lỗi xảy ra!';
            }
        }
        
        $this->view('category/edit', $data);
    }

    /**
     * Delete category
     */
    public function delete($id = null)
    {
        if ($id) {
            $this->categoryModel->delete($id);
        }
        $this->redirect('category');
    }
}
