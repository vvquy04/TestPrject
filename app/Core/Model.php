<?php
namespace App\Core;

/**
 * Base Model Class
 * All models should extend this class
 */
abstract class Model
{
    protected $db;
    protected $table;
    protected $primaryKey = 'id';
    protected $whereClause;
    protected $whereParams;
    
    /**
     * Constructor
     */
    public function __construct()
    {
        $this->db = Database::getInstance();
    }
    
    /**
     * Get all records
     * 
     * @return array
     */
    public function all()
    {
        $sql = "SELECT * FROM {$this->table}";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Find record by primary key
     * 
     * @param mixed $id Primary key value
     * @return array|false
     */
    public function find($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ? LIMIT 1";
        return $this->db->fetch($sql, [$id]);
    }
    
    /**
     * Find record by column value
     * 
     * @param string $column Column name
     * @param mixed $value Value to search
     * @return array|false
     */
    public function findBy($column, $value)
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$column} = ? LIMIT 1";
        return $this->db->fetch($sql, [$value]);
    }
    
    /**
     * Create new record
     * 
     * @param array $data Associative array of data
     * @return bool
     */
    public function create($data)
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $sql = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        
        return $this->db->execute($sql, array_values($data));
    }
    
    /**
     * Update record by primary key
     * 
     * @param mixed $id Primary key value
     * @param array $data Associative array of data
     * @return bool
     */
    public function update($id, $data)
    {
        $set = implode(' = ?, ', array_keys($data)) . ' = ?';
        $sql = "UPDATE {$this->table} SET {$set} WHERE {$this->primaryKey} = ?";
        
        $params = array_values($data);
        $params[] = $id;
        
        return $this->db->execute($sql, $params);
    }
    
    /**
     * Delete record by primary key
     * 
     * @param mixed $id Primary key value
     * @return bool
     */
    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = ?";
        return $this->db->execute($sql, [$id]);
    }
    
    /**
     * Build WHERE clause (simple query builder)
     * 
     * @param string $column Column name
     * @param string $operator Operator (=, !=, >, <, etc.)
     * @param mixed $value Value
     * @return $this
     */
    public function where($column, $operator, $value)
    {
        // This is a simple implementation
        // For full query builder, consider using a library
        $this->whereClause = " WHERE {$column} {$operator} ?";
        $this->whereParams = [$value];
        return $this;
    }
    
    /**
     * Execute the query built by where()
     * 
     * @return array
     */
    public function get()
    {
        $sql = "SELECT * FROM {$this->table}" . ($this->whereClause ?? '');
        return $this->db->fetchAll($sql, $this->whereParams ?? []);
    }
    
    /**
     * Begin database transaction
     */
    public function beginTransaction()
    {
        $this->db->beginTransaction();
    }
    
    /**
     * Commit database transaction
     */
    public function commit()
    {
        $this->db->commit();
    }
    
    /**
     * Rollback database transaction
     */
    public function rollback()
    {
        $this->db->rollback();
    }
    
    /**
     * Execute custom query and fetch all results
     * 
     * @param string $sql SQL query
     * @param array $params Parameters
     * @return array
     */
    public function fetchAll($sql, $params = [])
    {
        return $this->db->fetchAll($sql, $params);
    }
}
