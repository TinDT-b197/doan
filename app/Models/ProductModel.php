<?php
/**
 * Product Model
 */

class ProductModel extends Model
{
    protected $table = 'product_info';

    /**
     * Get products by category
     */
    public function getByCategory($categoryId, $orderBy = 'ID DESC', $limit = null, $offset = null)
    {
        $categoryId = intval($categoryId);
        return $this->getWhere("category_id = {$categoryId}", $orderBy, $limit, $offset);
    }

    /**
     * Get featured products
     */
    public function getFeatured($limit = 8)
    {
        $sql = "SELECT * FROM {$this->table} WHERE featured = 1 ORDER BY ID DESC LIMIT {$limit}";
        $result = $this->db->query($sql);
        return $this->db->fetchAll($result);
    }

    /**
     * Get new products
     */
    public function getNew($limit = 8)
    {
        return $this->getAll('ID DESC', $limit);
    }

    /**
     * Get top selling products
     */
    public function getTopSelling($limit = 8)
    {
        return $this->getAll('sold DESC', $limit);
    }

    /**
     * Search products
     */
    public function search($keyword, $limit = null, $offset = null)
    {
        $keyword = $this->db->escape($keyword);
        $sql = "SELECT * FROM {$this->table} WHERE title LIKE '%{$keyword}%' ORDER BY ID DESC";
        if ($limit !== null) {
            $sql .= " LIMIT {$limit}";
            if ($offset !== null) {
                $sql .= " OFFSET {$offset}";
            }
        }
        $result = $this->db->query($sql);
        return $this->db->fetchAll($result);
    }

    /**
     * Count search results
     */
    public function countSearch($keyword)
    {
        $keyword = $this->db->escape($keyword);
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE title LIKE '%{$keyword}%'";
        $result = $this->db->query($sql);
        $row = $this->db->fetch($result);
        return $row['total'];
    }

    /**
     * Get products with filters
     */
    public function getFiltered($filters = [], $orderBy = 'ID DESC', $limit = null, $offset = null)
    {
        $conditions = [];
        
        if (!empty($filters['category_id'])) {
            $conditions[] = "category_id = " . intval($filters['category_id']);
        }
        
        if (!empty($filters['brand_id'])) {
            $conditions[] = "brand_id = " . intval($filters['brand_id']);
        }
        
        if (!empty($filters['min_price'])) {
            $conditions[] = "new_price >= " . intval($filters['min_price']);
        }
        
        if (!empty($filters['max_price'])) {
            $conditions[] = "new_price <= " . intval($filters['max_price']);
        }
        
        $whereClause = count($conditions) > 0 ? implode(' AND ', $conditions) : '1';
        
        return $this->getWhere($whereClause, $orderBy, $limit, $offset);
    }

    /**
     * Count filtered products
     */
    public function countFiltered($filters = [])
    {
        $conditions = [];
        
        if (!empty($filters['category_id'])) {
            $conditions[] = "category_id = " . intval($filters['category_id']);
        }
        
        if (!empty($filters['brand_id'])) {
            $conditions[] = "brand_id = " . intval($filters['brand_id']);
        }
        
        if (!empty($filters['min_price'])) {
            $conditions[] = "new_price >= " . intval($filters['min_price']);
        }
        
        if (!empty($filters['max_price'])) {
            $conditions[] = "new_price <= " . intval($filters['max_price']);
        }
        
        $whereClause = count($conditions) > 0 ? implode(' AND ', $conditions) : null;
        
        return $this->count($whereClause);
    }

    /**
     * Get product images
     */
    public function getImages($productId)
    {
        $productId = intval($productId);
        $sql = "SELECT * FROM image_desc WHERE id_product = {$productId}";
        $result = $this->db->query($sql);
        return $this->db->fetchAll($result);
    }

    /**
     * Get related products
     */
    public function getRelated($productId, $categoryId, $limit = 4)
    {
        $productId = intval($productId);
        $categoryId = intval($categoryId);
        $sql = "SELECT * FROM {$this->table} WHERE category_id = {$categoryId} AND ID != {$productId} ORDER BY ID DESC LIMIT {$limit}";
        $result = $this->db->query($sql);
        return $this->db->fetchAll($result);
    }

    /**
     * Update stock after order
     */
    public function updateStock($productId, $quantity)
    {
        $productId = intval($productId);
        $quantity = intval($quantity);
        $sql = "UPDATE {$this->table} SET amount = amount - {$quantity}, sold = sold + {$quantity} WHERE ID = {$productId}";
        return $this->db->query($sql);
    }
}
