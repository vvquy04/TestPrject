<?php

namespace App\Repositories;

use mysqli;

/**
 * Base Repository Class
 * Provides common database operations
 */
abstract class BaseRepository
{
    protected mysqli $db;
    protected string $table;
    protected string $primaryKey = 'id';

    public function __construct()
    {
        $this->db = $this->getConnection();
    }

    /**
     * Get database connection
     */
    private function getConnection(): mysqli
    {
        $con = mysqli_connect("localhost", "root", "", "qlktx");
        
        if (mysqli_connect_errno()) {
            throw new \Exception("Failed to connect to MySQL: " . mysqli_connect_error());
        }
        
        mysqli_set_charset($con, "utf8mb4");
        
        return $con;
    }

    /**
     * Find record by ID
     */
    public function find($id): ?array
    {
        $id = $this->escape($id);
        $query = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = '{$id}' LIMIT 1";
        $result = mysqli_query($this->db, $query);
        
        if (!$result) {
            throw new \Exception("Query error: " . mysqli_error($this->db));
        }
        
        $data = mysqli_fetch_assoc($result);
        return $data ?: null;
    }

    /**
     * Get all records
     */
    public function all(array $conditions = [], string $orderBy = '', int $limit = 0): array
    {
        $query = "SELECT * FROM {$this->table}";
        
        if (!empty($conditions)) {
            $where = $this->buildWhere($conditions);
            $query .= " WHERE {$where}";
        }
        
        if (!empty($orderBy)) {
            $query .= " ORDER BY {$orderBy}";
        }
        
        if ($limit > 0) {
            $query .= " LIMIT {$limit}";
        }
        
        $result = mysqli_query($this->db, $query);
        
        if (!$result) {
            throw new \Exception("Query error: " . mysqli_error($this->db));
        }
        
        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        
        return $data;
    }

    /**
     * Find records by conditions
     */
    public function where(array $conditions, string $orderBy = '', int $limit = 0): array
    {
        return $this->all($conditions, $orderBy, $limit);
    }

    /**
     * Find first record by conditions
     */
    public function first(array $conditions): ?array
    {
        $results = $this->where($conditions, '', 1);
        return $results[0] ?? null;
    }

    /**
     * Create new record
     */
    public function create(array $data): bool
    {
        $fields = array_keys($data);
        $values = array_values($data);
        
        $fieldsStr = implode(', ', $fields);
        $valuesStr = implode(', ', array_map(function($value) {
            return "'" . $this->escape($value) . "'";
        }, $values));
        
        $query = "INSERT INTO {$this->table} ({$fieldsStr}) VALUES ({$valuesStr})";
        
        return mysqli_query($this->db, $query);
    }

    /**
     * Update record by ID
     */
    public function update($id, array $data): bool
    {
        $id = $this->escape($id);
        $sets = [];
        
        foreach ($data as $field => $value) {
            $sets[] = "{$field} = '" . $this->escape($value) . "'";
        }
        
        $setStr = implode(', ', $sets);
        $query = "UPDATE {$this->table} SET {$setStr} WHERE {$this->primaryKey} = '{$id}'";
        
        return mysqli_query($this->db, $query);
    }

    /**
     * Delete record by ID
     */
    public function delete($id): bool
    {
        $id = $this->escape($id);
        $query = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = '{$id}'";
        
        return mysqli_query($this->db, $query);
    }

    /**
     * Count records
     */
    public function count(array $conditions = []): int
    {
        $query = "SELECT COUNT(*) as total FROM {$this->table}";
        
        if (!empty($conditions)) {
            $where = $this->buildWhere($conditions);
            $query .= " WHERE {$where}";
        }
        
        $result = mysqli_query($this->db, $query);
        
        if (!$result) {
            throw new \Exception("Query error: " . mysqli_error($this->db));
        }
        
        $data = mysqli_fetch_assoc($result);
        return (int)($data['total'] ?? 0);
    }

    /**
     * Check if record exists
     */
    public function exists(array $conditions): bool
    {
        return $this->count($conditions) > 0;
    }

    /**
     * Execute raw query
     */
    public function query(string $sql)
    {
        return mysqli_query($this->db, $sql);
    }

    /**
     * Fetch all from result
     */
    public function fetchAll($result): array
    {
        $data = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        return $data;
    }

    /**
     * Fetch one from result
     */
    public function fetchOne($result): ?array
    {
        $data = mysqli_fetch_assoc($result);
        return $data ?: null;
    }

    /**
     * Begin transaction
     */
    public function beginTransaction(): bool
    {
        return mysqli_begin_transaction($this->db);
    }

    /**
     * Commit transaction
     */
    public function commit(): bool
    {
        return mysqli_commit($this->db);
    }

    /**
     * Rollback transaction
     */
    public function rollback(): bool
    {
        return mysqli_rollback($this->db);
    }

    /**
     * Escape string
     */
    protected function escape($value): string
    {
        if (is_null($value)) {
            return '';
        }
        return mysqli_real_escape_string($this->db, (string)$value);
    }

    /**
     * Build WHERE clause from conditions array
     */
    protected function buildWhere(array $conditions): string
    {
        $where = [];
        
        foreach ($conditions as $field => $value) {
            if (is_array($value)) {
                // Handle IN clause
                $values = array_map(function($v) {
                    return "'" . $this->escape($v) . "'";
                }, $value);
                $where[] = "{$field} IN (" . implode(',', $values) . ")";
            } elseif (is_null($value)) {
                $where[] = "{$field} IS NULL";
            } else {
                $where[] = "{$field} = '" . $this->escape($value) . "'";
            }
        }
        
        return implode(' AND ', $where);
    }

    /**
     * Get last insert ID
     */
    public function getLastInsertId(): int
    {
        return mysqli_insert_id($this->db);
    }

    /**
     * Get affected rows
     */
    public function getAffectedRows(): int
    {
        return mysqli_affected_rows($this->db);
    }

    /**
     * Get last error
     */
    public function getLastError(): string
    {
        return mysqli_error($this->db);
    }

    /**
     * Close connection
     */
    public function close(): void
    {
        mysqli_close($this->db);
    }

    /**
     * Destructor
     */
    public function __destruct()
    {
        if (isset($this->db)) {
            $this->close();
        }
    }
}
