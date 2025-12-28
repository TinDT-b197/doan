<?php
/**
 * Category Model
 */

class CategoryModel extends Model
{
    protected $table = 'danhmuc_info';

    /**
     * Get all categories
     */
    public function getAll($orderBy = 'id ASC', $limit = null)
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY {$orderBy}";
        if ($limit) {
            $sql .= " LIMIT {$limit}";
        }
        $result = $this->db->query($sql);
        return $this->db->fetchAll($result);
    }

    /**
     * Get category by ID
     */
    public function getById($id)
    {
        $id = intval($id);
        $sql = "SELECT * FROM {$this->table} WHERE id = {$id}";
        $result = $this->db->query($sql);
        return $this->db->fetch($result);
    }

    /**
     * Get category with product count
     */
    public function getWithProductCount()
    {
        $sql = "SELECT c.*, COUNT(p.ID) as product_count 
                FROM {$this->table} c 
                LEFT JOIN product_info p ON c.id = p.category_id 
                GROUP BY c.id 
                ORDER BY c.id ASC";
        $result = $this->db->query($sql);
        return $this->db->fetchAll($result);
    }

    /**
     * Delete category
     */
    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE id = " . intval($id);
        return $this->db->query($sql);
    }

    /**
     * Update category
     */
    public function update($id, $data)
    {
        $set = [];
        foreach ($data as $key => $value) {
            $value = $this->db->escape($value);
            $set[] = "{$key} = '{$value}'";
        }
        $setString = implode(', ', $set);
        
        $sql = "UPDATE {$this->table} SET {$setString} WHERE id = " . intval($id);
        return $this->db->query($sql);
    }
}
