<?php
/**
 * Admin Product Controller
 */

require_once APP_PATH . 'Controllers/Admin/AdminController.php';

class AdminProductController extends AdminController
{
    private $productModel;
    private $categoryModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireAdminLogin();
        $this->productModel = $this->model('ProductModel');
        $this->categoryModel = $this->model('CategoryModel');
    }

    /**
     * List products
     */
    public function index()
    {
        $data = [];
        $data['products'] = $this->productModel->getAll('ID DESC');
        $this->view('product/index', $data);
    }

    /**
     * Add product
     */
    public function add()
    {
        $data = [];
        $data['categories'] = $this->categoryModel->getAll();
        $data['error'] = '';
        $data['success'] = '';
        
        if (isPost()) {
            $productData = [
                'title' => $this->post('title'),
                'category_id' => $this->post('category_id'),
                'old_price' => $this->post('old_price', 0),
                'new_price' => $this->post('new_price'),
                'description' => $this->post('description'),
                'amount' => $this->post('amount', 0),
                'featured' => $this->post('featured', 0)
            ];
            
            // Handle image upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $imageName = time() . '_' . $_FILES['image']['name'];
                $uploadPath = PUBLIC_PATH . 'img/' . $imageName;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                    $productData['image_name'] = $imageName;
                }
            }
            
            $id = $this->productModel->insert($productData);
            
            if ($id) {
                $data['success'] = 'Thêm sản phẩm thành công!';
            } else {
                $data['error'] = 'Có lỗi xảy ra!';
            }
        }
        
        $this->view('product/add', $data);
    }

    /**
     * Edit product
     */
    public function edit($id = null)
    {
        if (!$id) {
            $this->redirect('product');
            return;
        }
        
        $data = [];
        $data['product'] = $this->productModel->getById($id);
        $data['categories'] = $this->categoryModel->getAll();
        $data['error'] = '';
        $data['success'] = '';
        
        if (!$data['product']) {
            $this->redirect('product');
            return;
        }
        
        if (isPost()) {
            $productData = [
                'title' => $this->post('title'),
                'category_id' => $this->post('category_id'),
                'old_price' => $this->post('old_price', 0),
                'new_price' => $this->post('new_price'),
                'description' => $this->post('description'),
                'amount' => $this->post('amount', 0),
                'featured' => $this->post('featured', 0)
            ];
            
            // Handle image upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $imageName = time() . '_' . $_FILES['image']['name'];
                $uploadPath = PUBLIC_PATH . 'img/' . $imageName;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                    $productData['image_name'] = $imageName;
                }
            }
            
            if ($this->productModel->update($id, $productData)) {
                $data['success'] = 'Cập nhật sản phẩm thành công!';
                $data['product'] = $this->productModel->getById($id);
            } else {
                $data['error'] = 'Có lỗi xảy ra!';
            }
        }
        
        $this->view('product/edit', $data);
    }

    /**
     * Delete product
     */
    public function delete($id = null)
    {
        if ($id) {
            $this->productModel->delete($id);
        }
        $this->redirect('product');
    }
}
