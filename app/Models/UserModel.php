<?php
/**
 * User Model
 */

class UserModel extends Model
{
    protected $table = 'user_info';

    /**
     * Find user by email
     */
    public function findByEmail($email)
    {
        $email = $this->db->escape($email);
        $sql = "SELECT * FROM {$this->table} WHERE email = '{$email}'";
        $result = $this->db->query($sql);
        return $this->db->fetch($result);
    }

    /**
     * Authenticate user
     */
    public function authenticate($email, $password)
    {
        $email = $this->db->escape($email);
        $password = $this->db->escape($password);
        
        $sql = "SELECT * FROM {$this->table} WHERE email = '{$email}' AND password = '{$password}'";
        $result = $this->db->query($sql);
        
        if ($this->db->numRows($result) > 0) {
            return $this->db->fetch($result);
        }
        return false;
    }

    /**
     * Register new user
     */
    public function register($data)
    {
        return $this->insert($data);
    }

    /**
     * Check if email exists
     */
    public function emailExists($email)
    {
        $email = $this->db->escape($email);
        $sql = "SELECT ID FROM {$this->table} WHERE email = '{$email}'";
        $result = $this->db->query($sql);
        return $this->db->numRows($result) > 0;
    }

    /**
     * Update password
     */
    public function updatePassword($userId, $newPassword)
    {
        $newPassword = $this->db->escape($newPassword);
        $sql = "UPDATE {$this->table} SET password = '{$newPassword}' WHERE ID = " . intval($userId);
        return $this->db->query($sql);
    }

    /**
     * Get user orders
     */
    public function getOrders($userId)
    {
        $userId = intval($userId);
        $sql = "SELECT * FROM order_user WHERE ID_user = {$userId} ORDER BY NgayDat DESC";
        $result = $this->db->query($sql);
        return $this->db->fetchAll($result);
    }
}
