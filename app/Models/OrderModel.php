<?php
/**
 * Order Model
 */

class OrderModel extends Model
{
    protected $table = 'order_user';

    /**
     * Get order by ID
     */
    public function getById($id)
    {
        $id = intval($id);
        $sql = "SELECT * FROM {$this->table} WHERE ID_order = {$id}";
        $result = $this->db->query($sql);
        return $this->db->fetch($result);
    }

    /**
     * Get orders by user
     */
    public function getByUser($userId)
    {
        $userId = intval($userId);
        return $this->getWhere("ID_user = {$userId}", 'NgayDat DESC');
    }

    /**
     * Create order
     */
    public function create($data)
    {
        $ghiChu = isset($data['GhiChu']) ? $data['GhiChu'] : 'Không chú thích';
        $sql = "INSERT INTO {$this->table} 
                (ID_user, Hoten, SDT, DiaChi, GhiChu, NgayDat, Tongtien) 
                VALUES 
                ('{$data['ID_user']}', '{$data['Hoten']}', '{$data['SDT']}', 
                 '{$data['DiaChi']}', '{$ghiChu}', '{$data['NgayDat']}', 
                 '{$data['Tongtien']}')";
        $this->db->query($sql);
        return $this->db->insertId();
    }

    /**
     * Add order detail
     */
    public function addDetail($data)
    {
        $date = date('Y-m-d H:i:s');
        $sql = "INSERT INTO order_info 
                (ID_order, ID_product, Soluong, Gia, NgayDat) 
                VALUES 
                ('{$data['ID_order']}', '{$data['ID_product']}', 
                 '{$data['SoLuong']}', '{$data['DonGia']}', '{$date}')";
        return $this->db->query($sql);
    }

    /**
     * Get order details
     */
    public function getDetails($orderId)
    {
        $orderId = intval($orderId);
        $sql = "SELECT od.*, p.title, p.image_name 
                FROM order_info od 
                JOIN product_info p ON od.ID_product = p.ID 
                WHERE od.ID_order = {$orderId}";
        $result = $this->db->query($sql);
        return $this->db->fetchAll($result);
    }

    /**
     * Get all orders with user info
     */
    public function getAllWithUser()
    {
        $sql = "SELECT o.*, u.username, u.email 
                FROM {$this->table} o 
                LEFT JOIN user_info u ON o.ID_user = u.ID 
                ORDER BY o.NgayDat DESC";
        $result = $this->db->query($sql);
        return $this->db->fetchAll($result);
    }

    /**
     * Update order status
     */
    public function updateStatus($orderId, $status)
    {
        $orderId = intval($orderId);
        $status = $this->db->escape($status);
        $sql = "UPDATE {$this->table} SET TrangThai = '{$status}' WHERE ID_order = {$orderId}";
        return $this->db->query($sql);
    }

    /**
     * Delete order
     */
    public function delete($id)
    {
        $id = intval($id);
        // Delete order details first
        $this->db->query("DELETE FROM order_info WHERE ID_order = {$id}");
        // Delete order
        $sql = "DELETE FROM {$this->table} WHERE ID_order = {$id}";
        return $this->db->query($sql);
    }

    /**
     * Get order statistics
     */
    public function getStatistics()
    {
        $stats = [];
        
        // Total orders
        $result = $this->db->query("SELECT COUNT(*) as total FROM {$this->table}");
        $row = $this->db->fetch($result);
        $stats['total_orders'] = $row['total'];
        
        // Total revenue
        $result = $this->db->query("SELECT SUM(Tongtien) as total FROM {$this->table}");
        $row = $this->db->fetch($result);
        $stats['total_revenue'] = $row['total'] ?? 0;
        
        // Today's orders
        $today = date('Y-m-d');
        $result = $this->db->query("SELECT COUNT(*) as total FROM {$this->table} WHERE DATE(NgayDat) = '{$today}'");
        $row = $this->db->fetch($result);
        $stats['today_orders'] = $row['total'];
        
        return $stats;
    }
}
