<?php
/**
 * Wishlist Controller
 */

class WishlistController extends Controller
{
    private $wishlistModel;
    private $productModel;

    public function __construct()
    {
        $this->wishlistModel = $this->model('WishlistModel');
        $this->productModel = $this->model('ProductModel');
    }

    /**
     * View wishlist
     */
    public function index()
    {
        if (!$this->isLoggedIn()) {
            $_SESSION['login_message'] = t('please_login_to_view_wishlist');
            $this->redirect('user/login');
            return;
        }
        
        $data = [];
        $data['wishlistItems'] = $this->wishlistModel->getByUser($_SESSION['user_id']);
        
        $this->view('wishlist/index', $data);
    }

    /**
     * Add to wishlist
     */
    public function add($productId = null)
    {
        if (!$this->isLoggedIn()) {
            $_SESSION['login_message'] = t('please_login_to_add_wishlist');
            $this->redirect('user/login');
            return;
        }
        
        if (!$productId) {
            $productId = $this->get('id') ?? $this->post('product_id');
        }
        
        if ($productId) {
            $this->wishlistModel->add($_SESSION['user_id'], $productId);
        }
        
        // Check if AJAX request
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => true]);
            exit;
        }
        
        $referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : BASE_URL . 'wishlist';
        header('Location: ' . $referer);
        exit;
    }

    /**
     * Remove from wishlist
     */
    public function remove($productId = null)
    {
        $this->requireLogin();
        
        if (!$productId) {
            $productId = $this->get('id');
        }
        
        if ($productId) {
            $this->wishlistModel->remove($_SESSION['user_id'], $productId);
        }
        
        // Check if AJAX request
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => true]);
            exit;
        }
        
        $this->redirect('wishlist');
    }

    /**
     * Get wishlist count (AJAX)
     */
    public function count()
    {
        $count = 0;
        if ($this->isLoggedIn()) {
            $count = $this->wishlistModel->countByUser($_SESSION['user_id']);
        }
        
        header('Content-Type: application/json');
        echo json_encode(['count' => $count]);
        exit;
    }
}
