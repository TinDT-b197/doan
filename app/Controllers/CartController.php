<?php
/**
 * Cart Controller
 */

class CartController extends Controller
{
    private $cartModel;
    private $productModel;
    private $orderModel;

    public function __construct()
    {
        $this->cartModel = $this->model('CartModel');
        $this->productModel = $this->model('ProductModel');
        $this->orderModel = $this->model('OrderModel');
    }

    /**
     * View cart
     */
    public function index()
    {
        $data = [];
        
        // Get cart items
        $cartItems = $this->cartModel->getAll();
        $data['cartItems'] = [];
        $data['total'] = 0;
        
        if (!empty($cartItems)) {
            $productIds = array_keys($cartItems);
            $sql = "SELECT * FROM product_info WHERE ID IN (" . implode(',', $productIds) . ")";
            $result = Database::getInstance()->query($sql);
            $products = Database::getInstance()->fetchAll($result);
            
            foreach ($products as $product) {
                $quantity = $cartItems[$product['ID']];
                $product['cart_quantity'] = $quantity;
                $product['subtotal'] = $product['new_price'] * $quantity;
                $data['cartItems'][] = $product;
                $data['total'] += $product['subtotal'];
            }
        }
        
        $data['error'] = $this->get('error');
        $data['success'] = $this->get('success');
        
        $this->view('cart/index', $data);
    }

    /**
     * Add to cart
     */
    public function add()
    {
        if (!$this->isLoggedIn()) {
            $_SESSION['login_message'] = t('please_login_to_add_cart');
            $this->redirect('user/login');
            return;
        }
        
        $productId = $this->post('product_id') ?? $this->get('id');
        $quantity = $this->post('quantity', 1);
        
        if ($productId) {
            $this->cartModel->add($productId, $quantity);
        }
        
        $this->redirect('cart');
    }

    /**
     * Update cart
     */
    public function update()
    {
        if (isPost()) {
            $quantities = $this->post('quantity');
            
            if (is_array($quantities)) {
                foreach ($quantities as $productId => $quantity) {
                    $this->cartModel->update($productId, $quantity);
                }
            }
        }
        
        $this->redirect('cart');
    }

    /**
     * Remove from cart
     */
    public function remove($productId = null)
    {
        if (!$productId) {
            $productId = $this->get('id');
        }
        
        if ($productId) {
            $this->cartModel->remove($productId);
        }
        
        $this->redirect('cart');
    }

    /**
     * Checkout
     */
    public function checkout()
    {
        if (!$this->isLoggedIn()) {
            $this->redirect('user/login');
            return;
        }
        
        if ($this->cartModel->isEmpty()) {
            $this->redirect('cart');
            return;
        }
        
        $error = '';
        $success = false;
        
        if (isPost()) {
            $name = $this->post('name');
            $phone = $this->post('phone');
            $address = $this->post('address');
            $note = $this->post('note', '');
            $paymentMethod = $this->post('payment_method', 'cod');
            $shippingFee = intval($this->post('shipping_fee', 0));
            
            // Validate
            if (empty($name)) {
                $error = 'Bạn chưa nhập tên người nhận';
            } elseif (empty($phone)) {
                $error = 'Bạn chưa nhập số điện thoại';
            } elseif (empty($address)) {
                $error = 'Bạn chưa nhập địa chỉ';
            }
            
            if (empty($error)) {
                // Calculate total
                $cartItems = $this->cartModel->getAll();
                $productIds = array_keys($cartItems);
                
                $sql = "SELECT * FROM product_info WHERE ID IN (" . implode(',', $productIds) . ")";
                $result = Database::getInstance()->query($sql);
                $products = Database::getInstance()->fetchAll($result);
                
                $total = 0;
                foreach ($products as $product) {
                    $total += $product['new_price'] * $cartItems[$product['ID']];
                }
                
                $grandTotal = $total + $shippingFee;
                
                // Create order (Tongtien includes shipping fee)
                $orderData = [
                    'ID_user' => $_SESSION['user_id'],
                    'Hoten' => $name,
                    'SDT' => $phone,
                    'DiaChi' => $address,
                    'GhiChu' => $note . ($shippingFee > 0 ? ' (Phí ship: ' . number_format($shippingFee) . 'đ)' : ''),
                    'NgayDat' => date('Y-m-d H:i:s'),
                    'Tongtien' => $grandTotal
                ];
                
                $orderId = $this->orderModel->create($orderData);
                
                if ($orderId) {
                    // Add order details
                    foreach ($products as $product) {
                        $detailData = [
                            'ID_order' => $orderId,
                            'ID_product' => $product['ID'],
                            'SoLuong' => $cartItems[$product['ID']],
                            'DonGia' => $product['new_price']
                        ];
                        $this->orderModel->addDetail($detailData);
                        
                        // Update stock
                        $this->productModel->updateStock($product['ID'], $cartItems[$product['ID']]);
                    }
                    
                    // Clear cart
                    $this->cartModel->clear();
                    
                    // Store order info for success page
                    $_SESSION['last_order'] = [
                        'id' => $orderId,
                        'total' => $grandTotal,
                        'payment_method' => $paymentMethod
                    ];
                    
                    $this->redirect('cart/success');
                    return;
                } else {
                    $error = 'Có lỗi xảy ra khi tạo đơn hàng';
                }
            }
        }
        
        // Get cart data for checkout page
        $data = [];
        $cartItems = $this->cartModel->getAll();
        $data['cartItems'] = [];
        $data['total'] = 0;
        
        if (!empty($cartItems)) {
            $productIds = array_keys($cartItems);
            $sql = "SELECT * FROM product_info WHERE ID IN (" . implode(',', $productIds) . ")";
            $result = Database::getInstance()->query($sql);
            $products = Database::getInstance()->fetchAll($result);
            
            foreach ($products as $product) {
                $quantity = $cartItems[$product['ID']];
                $product['cart_quantity'] = $quantity;
                $product['subtotal'] = $product['new_price'] * $quantity;
                $data['cartItems'][] = $product;
                $data['total'] += $product['subtotal'];
            }
        }
        
        $data['error'] = $error;
        
        $this->view('cart/checkout', $data);
    }

    /**
     * Order success page
     */
    public function success()
    {
        $data = [];
        
        if (isset($_SESSION['last_order'])) {
            $data['order'] = $_SESSION['last_order'];
            unset($_SESSION['last_order']);
        } else {
            $this->redirect('');
            return;
        }
        
        $this->view('cart/success', $data);
    }

    /**
     * Get cart count (AJAX)
     */
    public function count()
    {
        header('Content-Type: application/json');
        echo json_encode(['count' => $this->cartModel->count()]);
        exit;
    }
}
