<?php
/**
 * Admin Dashboard Controller
 */

require_once APP_PATH . 'Controllers/Admin/AdminController.php';

class AdminDashboardController extends AdminController
{
    public function __construct()
    {
        parent::__construct();
        $this->requireAdminLogin();
    }

    /**
     * Dashboard index
     */
    public function index()
    {
        $db = Database::getInstance();
        $data = [];
        
        // Get statistics
        // Total users
        $result = $db->query("SELECT COUNT(*) as total FROM user_info");
        $row = $db->fetch($result);
        $data['totalUsers'] = $row['total'];
        
        // Total products
        $result = $db->query("SELECT COUNT(*) as total FROM product_info");
        $row = $db->fetch($result);
        $data['totalProducts'] = $row['total'];
        
        // Total orders
        $result = $db->query("SELECT COUNT(*) as total FROM order_user");
        $row = $db->fetch($result);
        $data['totalOrders'] = $row['total'];
        
        // Total revenue
        $result = $db->query("SELECT SUM(Tongtien) as total FROM order_user");
        $row = $db->fetch($result);
        $data['totalRevenue'] = $row['total'] ?? 0;
        
        // Recent orders
        $result = $db->query("SELECT * FROM order_user ORDER BY NgayDat DESC LIMIT 5");
        $data['recentOrders'] = $db->fetchAll($result);
        
        $this->view('dashboard/index', $data);
    }
}
