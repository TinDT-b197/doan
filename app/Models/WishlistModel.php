<?php
/**
 * Wishlist Model
 */

class WishlistModel extends Model
{
    protected $table = 'wishlist';

    /**
     * Get wishlist by user
     */
    public function getByUser($userId)
    {
        $userId = intval($userId);
        $sql = "SELECT w.*, p.* 
                FROM {$this->table} w 
                JOIN product_info p ON w.product_id = p.ID 
                WHERE w.user_id = {$userId}";
        $result = $this->db->query($sql);
        return $this->db->fetchAll($result);
    }

    /**
     * Add to wishlist
     */
    public function add($userId, $productId)
    {
        $userId = intval($userId);
        $productId = intval($productId);
        
        // Check if already exists
        $sql = "SELECT * FROM {$this->table} WHERE user_id = {$userId} AND product_id = {$productId}";
        $result = $this->db->query($sql);
        
        if ($this->db->numRows($result) == 0) {
            $sql = "INSERT INTO {$this->table} (user_id, product_id) VALUES ({$userId}, {$productId})";
            return $this->db->query($sql);
        }
        return false;
    }

    /**
     * Remove from wishlist
     */
    public function remove($userId, $productId)
    {
        $userId = intval($userId);
        $productId = intval($productId);
        $sql = "DELETE FROM {$this->table} WHERE user_id = {$userId} AND product_id = {$productId}";
        return $this->db->query($sql);
    }

    /**
     * Check if product in wishlist
     */
    public function isInWishlist($userId, $productId)
    {
        $userId = intval($userId);
        $productId = intval($productId);
        $sql = "SELECT * FROM {$this->table} WHERE user_id = {$userId} AND product_id = {$productId}";
        $result = $this->db->query($sql);
        return $this->db->numRows($result) > 0;
    }

    /**
     * Count wishlist items
     */
    public function countByUser($userId)
    {
        $userId = intval($userId);
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE user_id = {$userId}";
        $result = $this->db->query($sql);
        $row = $this->db->fetch($result);
        return $row['total'];
    }
}
