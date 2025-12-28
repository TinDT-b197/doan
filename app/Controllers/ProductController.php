<?php
/**
 * Product Controller
 */

class ProductController extends Controller
{
    private $productModel;
    private $categoryModel;
    private $commentModel;

    public function __construct()
    {
        $this->productModel = $this->model('ProductModel');
        $this->categoryModel = $this->model('CategoryModel');
        $this->commentModel = $this->model('CommentModel');
    }

    /**
     * Product listing
     */
    public function index()
    {
        $data = [];
        
        // Get filters
        $categoryId = $this->get('category_id');
        $brandId = $this->get('brand_id');
        $minPrice = $this->get('min_price');
        $maxPrice = $this->get('max_price');
        $sortOrder = $this->get('sort', 'default');
        $page = $this->get('page', 1);
        $limit = 9;
        $offset = ($page - 1) * $limit;
        
        // Build order by clause
        $orderBy = 'ID DESC';
        switch ($sortOrder) {
            case 'price_asc':
                $orderBy = 'CAST(new_price AS UNSIGNED) ASC';
                break;
            case 'price_desc':
                $orderBy = 'CAST(new_price AS UNSIGNED) DESC';
                break;
            case 'name_asc':
                $orderBy = 'LOWER(title) ASC';
                break;
            case 'name_desc':
                $orderBy = 'LOWER(title) DESC';
                break;
        }
        
        // Build filters
        $filters = [];
        if ($categoryId) $filters['category_id'] = $categoryId;
        if ($brandId) $filters['brand_id'] = $brandId;
        if ($minPrice) $filters['min_price'] = $minPrice;
        if ($maxPrice) $filters['max_price'] = $maxPrice;
        
        // Get products
        $data['products'] = $this->productModel->getFiltered($filters, $orderBy, $limit, $offset);
        $data['totalProducts'] = $this->productModel->countFiltered($filters);
        $data['totalPages'] = ceil($data['totalProducts'] / $limit);
        $data['currentPage'] = $page;
        
        // Get categories for sidebar
        $data['categories'] = $this->categoryModel->getWithProductCount();
        $data['currentCategoryId'] = $categoryId;
        $data['currentBrandId'] = $brandId;
        $data['sortOrder'] = $sortOrder;
        $data['minPrice'] = $minPrice;
        $data['maxPrice'] = $maxPrice;
        
        // Get current category info
        if ($categoryId) {
            $data['currentCategory'] = $this->categoryModel->getById($categoryId);
        }
        
        $this->view('product/list', $data);
    }

    /**
     * Product detail
     */
    public function detail($id = null)
    {
        if (!$id) {
            $id = $this->get('id');
        }
        
        if (!$id) {
            $this->redirect('product');
            return;
        }
        
        $data = [];
        
        // Get product
        $data['product'] = $this->productModel->getById($id);
        
        if (!$data['product']) {
            $this->redirect('product');
            return;
        }
        
        // Get product images
        $data['images'] = $this->productModel->getImages($id);
        
        // Get related products
        $data['relatedProducts'] = $this->productModel->getRelated($id, $data['product']['category_id'], 4);
        
        // Get comments
        $data['comments'] = $this->commentModel->getByProduct($id);
        
        // Get categories for navigation
        $data['categories'] = $this->categoryModel->getAll();
        
        $this->view('product/detail', $data);
    }

    /**
     * Search products
     */
    public function search()
    {
        $data = [];
        
        $keyword = $this->get('keyword', '');
        $page = $this->get('page', 1);
        $limit = 9;
        $offset = ($page - 1) * $limit;
        
        if (empty($keyword)) {
            $this->redirect('product');
            return;
        }
        
        // Search products
        $data['products'] = $this->productModel->search($keyword, $limit, $offset);
        $data['totalProducts'] = $this->productModel->countSearch($keyword);
        $data['totalPages'] = ceil($data['totalProducts'] / $limit);
        $data['currentPage'] = $page;
        $data['keyword'] = $keyword;
        
        // Get categories for sidebar
        $data['categories'] = $this->categoryModel->getWithProductCount();
        
        $this->view('product/search', $data);
    }

    /**
     * Add comment
     */
    public function addComment()
    {
        if (!$this->isLoggedIn()) {
            $this->redirect('user/login');
            return;
        }
        
        if (isPost()) {
            $productId = $this->post('product_id');
            $content = $this->post('content');
            $rating = $this->post('rating', 5);
            
            $data = [
                'ID_product' => $productId,
                'ID_user' => $_SESSION['user_id'],
                'content' => $content,
                'rating' => $rating,
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $this->commentModel->add($data);
            
            $this->redirect('product/detail/' . $productId);
        }
    }
}
