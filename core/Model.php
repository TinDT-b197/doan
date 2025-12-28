<?php
/**
 * Base Model Class
 * All models extend this class
 */

class Model
{
    protected $db;
    protected $conn;
    protected $table;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->conn = $this->db->getConnection();
    }

    /**
     * Get all records
     */
    public function getAll($orderBy = 'ID DESC', $limit = null)
    {
        $sql = "SELECT * FROM {$this->table} ORDER BY {$orderBy}";
        if ($limit) {
            $sql .= " LIMIT {$limit}";
        }
        $result = $this->db->query($sql);
        return $this->db->fetchAll($result);
    }

    /**
     * Get record by ID
     */
    public function getById($id)
    {
        $id = intval($id);
        $sql = "SELECT * FROM {$this->table} WHERE ID = {$id}";
        $result = $this->db->query($sql);
        return $this->db->fetch($result);
    }

    /**
     * Get records by condition
     */
    public function getWhere($conditions, $orderBy = 'ID DESC', $limit = null, $offset = null)
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$conditions} ORDER BY {$orderBy}";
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
     * Count records
     */
    public function count($conditions = null)
    {
        $sql = "SELECT COUNT(*) as total FROM {$this->table}";
        if ($conditions) {
            $sql .= " WHERE {$conditions}";
        }
        $result = $this->db->query($sql);
        $row = $this->db->fetch($result);
        return $row['total'];
    }

    /**
     * Insert record
     */
    public function insert($data)
    {
        $fields = implode(', ', array_keys($data));
        $values = "'" . implode("', '", array_map([$this->db, 'escape'], array_values($data))) . "'";
        
        $sql = "INSERT INTO {$this->table} ({$fields}) VALUES ({$values})";
        $this->db->query($sql);
        return $this->db->insertId();
    }

    /**
     * Update record
     */
    public function update($id, $data)
    {
        $set = [];
        foreach ($data as $key => $value) {
            $value = $this->db->escape($value);
            $set[] = "{$key} = '{$value}'";
        }
        $setString = implode(', ', $set);
        
        $sql = "UPDATE {$this->table} SET {$setString} WHERE ID = " . intval($id);
        return $this->db->query($sql);
    }

    /**
     * Delete record
     */
    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE ID = " . intval($id);
        return $this->db->query($sql);
    }

    /**
     * Execute custom query
     */
    public function query($sql)
    {
        return $this->db->query($sql);
    }

    /**
     * Fetch single row from result
     */
    public function fetch($result)
    {
        return $this->db->fetch($result);
    }

    /**
     * Fetch all rows from result
     */
    public function fetchAll($result)
    {
        return $this->db->fetchAll($result);
    }
}
