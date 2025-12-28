<?php
/**
 * Home Controller
 */

class HomeController extends Controller
{
    private $productModel;
    private $categoryModel;

    public function __construct()
    {
        $this->productModel = $this->model('ProductModel');
        $this->categoryModel = $this->model('CategoryModel');
    }

    /**
     * Homepage
     */
    public function index()
    {
        // Handle language/currency change
        if (isset($_GET['lang'])) {
            $_SESSION['lang'] = $_GET['lang'];
        }
        if (isset($_GET['currency'])) {
            $_SESSION['currency'] = $_GET['currency'];
        }

        $data = [];
        
        // Get categories for display
        $data['categories'] = $this->categoryModel->getAll('id ASC', 3);
        $data['allCategories'] = $this->categoryModel->getAll();
        
        // Get category ID if filtering
        $categoryId = $this->get('category_id');
        
        // Get products
        if ($categoryId) {
            $data['products'] = $this->productModel->getByCategory($categoryId, 'ID DESC', 12);
        } else {
            $data['products'] = $this->productModel->getNew(12);
        }
        
        // Get featured products
        $data['featuredProducts'] = $this->productModel->getFeatured(8);
        
        // Get top selling
        $data['topSelling'] = $this->productModel->getTopSelling(8);
        
        $data['currentCategoryId'] = $categoryId;
        
        $this->view('home/index', $data);
    }

    /**
     * Change language
     */
    public function language($lang = 'vi')
    {
        $_SESSION['lang'] = $lang;
        $referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : BASE_URL;
        header('Location: ' . $referer);
        exit;
    }

    /**
     * Change currency
     */
    public function currency($currency = 'VND')
    {
        $_SESSION['currency'] = $currency;
        $referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : BASE_URL;
        header('Location: ' . $referer);
        exit;
    }
}
