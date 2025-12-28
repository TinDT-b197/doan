<?php
// Product Routes - Xử lý routing cho sản phẩm
require_once __DIR__ . '/../app/Controllers/ProductController.php';

// Khởi tạo controller
$controller = new ProductController();

// Xác định action từ URL hoặc mặc định là 'list'
$action = isset($_GET['action']) ? $_GET['action'] : 'list';

// Route đến method tương ứng
switch ($action) {
    case 'list':
        $controller->list();
        break;
    
    // Có thể thêm các action khác trong tương lai
    // case 'detail':
    //     $controller->detail();
    //     break;
    
    default:
        $controller->list();
        break;
}
