<?php
/**
 * Comment Model
 */

class CommentModel extends Model
{
    protected $table = 'comment_user';

    /**
     * Get comments by product
     */
    public function getByProduct($productId)
    {
        $productId = intval($productId);
        $sql = "SELECT * FROM {$this->table} 
                WHERE ID_product = {$productId} 
                ORDER BY ID DESC";
        $result = $this->db->query($sql);
        return $this->db->fetchAll($result);
    }

    /**
     * Add comment
     */
    public function add($data)
    {
        $userId = intval($data['ID_user']);
        $productId = intval($data['ID_product']);
        $username = $this->db->escape($data['username']);
        $comment = $this->db->escape($data['Comment']);
        
        $sql = "INSERT INTO {$this->table} (ID_user, ID_product, username, Comment) 
                VALUES ({$userId}, {$productId}, '{$username}', '{$comment}')";
        return $this->db->query($sql);
    }

    /**
     * Get all comments with product info
     */
    public function getAllWithDetails()
    {
        $sql = "SELECT c.*, p.title as product_title 
                FROM {$this->table} c 
                LEFT JOIN product_info p ON c.ID_product = p.ID 
                ORDER BY c.ID DESC";
        $result = $this->db->query($sql);
        return $this->db->fetchAll($result);
    }

    /**
     * Delete comment
     */
    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE ID = " . intval($id);
        return $this->db->query($sql);
    }

    /**
     * Reply to comment
     */
    public function reply($id, $reply)
    {
        $id = intval($id);
        $reply = $this->db->escape($reply);
        $sql = "UPDATE {$this->table} SET Rep_comment = '{$reply}', status = 'Đã trả lời' WHERE ID = {$id}";
        return $this->db->query($sql);
    }
}
