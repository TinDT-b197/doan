<?php
/**
 * Admin Order Controller
 */

require_once APP_PATH . 'Controllers/Admin/AdminController.php';

class AdminOrderController extends AdminController
{
    private $orderModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireAdminLogin();
        $this->orderModel = $this->model('OrderModel');
    }

    /**
     * List orders
     */
    public function index()
    {
        $data = [];
        $data['orders'] = $this->orderModel->getAllWithUser();
        $this->view('order/index', $data);
    }

    /**
     * View order details
     */
    public function detail($id = null)
    {
        if (!$id) {
            $this->redirect('order');
            return;
        }
        
        $data = [];
        $data['order'] = $this->orderModel->getById($id);
        $data['orderDetails'] = $this->orderModel->getDetails($id);
        
        if (!$data['order']) {
            $this->redirect('order');
            return;
        }
        
        $this->view('order/detail', $data);
    }

    /**
     * Update order status
     */
    public function updateStatus($id = null)
    {
        if ($id && isPost()) {
            $status = $this->post('status');
            $this->orderModel->updateStatus($id, $status);
        }
        $this->redirect('order');
    }

    /**
     * Delete order
     */
    public function delete($id = null)
    {
        if ($id) {
            $this->orderModel->delete($id);
        }
        $this->redirect('order');
    }
}
