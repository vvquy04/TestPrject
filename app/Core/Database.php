<?php
namespace App\Core;

use PDO;
use PDOException;

/**
 * Database Class
 * Singleton PDO wrapper for database operations
 */
class Database
{
    private static $instance = null;
    private $pdo;
    
    /**
     * Private constructor (Singleton pattern)
     */
    private function __construct()
    {
        $config = require __DIR__ . '/../../config/database.php';
        
        try {
            $dsn = "mysql:host={$config['host']};dbname={$config['database']};charset={$config['charset']}";
            $this->pdo = new PDO($dsn, $config['username'], $config['password'], $config['options']);
        } catch (PDOException $e) {
            $this->logError("Database connection failed: " . $e->getMessage());
            die("Database connection failed. Please check logs.");
        }
    }
    
    /**
     * Get Database instance (Singleton)
     * 
     * @return Database
     */
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Execute a query and return PDOStatement
     * 
     * @param string $sql SQL query
     * @param array $params Parameters for prepared statement
     * @return \PDOStatement
     */
    public function query($sql, $params = [])
    {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            $this->logError("Query failed: " . $e->getMessage() . " | SQL: $sql");
            throw $e;
        }
    }
    
    /**
     * Fetch all rows from query
     * 
     * @param string $sql SQL query
     * @param array $params Parameters
     * @return array
     */
    public function fetchAll($sql, $params = [])
    {
        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll();
    }
    
    /**
     * Fetch single row from query
     * 
     * @param string $sql SQL query
     * @param array $params Parameters
     * @return array|false
     */
    public function fetch($sql, $params = [])
    {
        $stmt = $this->query($sql, $params);
        return $stmt->fetch();
    }
    
    /**
     * Execute INSERT, UPDATE, DELETE query
     * 
     * @param string $sql SQL query
     * @param array $params Parameters
     * @return bool
     */
    public function execute($sql, $params = [])
    {
        try {
            $stmt = $this->query($sql, $params);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            return false;
        }
    }
    
    /**
     * Begin transaction
     */
    public function beginTransaction()
    {
        $this->pdo->beginTransaction();
    }
    
    /**
     * Commit transaction
     */
    public function commit()
    {
        $this->pdo->commit();
    }
    
    /**
     * Rollback transaction
     */
    public function rollback()
    {
        $this->pdo->rollback();
    }
    
    /**
     * Get last inserted ID
     * 
     * @return string
     */
    public function lastInsertId()
    {
        return $this->pdo->lastInsertId();
    }
    
    /**
     * Get row count from last query
     * 
     * @return int
     */
    public function rowCount()
    {
        return $this->pdo->query("SELECT FOUND_ROWS()")->fetchColumn();
    }
    
    /**
     * Log error to file
     * 
     * @param string $message Error message
     */
    private function logError($message)
    {
        $logFile = __DIR__ . '/../../storage/logs/database.log';
        $timestamp = date('Y-m-d H:i:s');
        file_put_contents($logFile, "[$timestamp] $message" . PHP_EOL, FILE_APPEND);
    }
    
    /**
     * Prevent cloning (Singleton)
     */
    private function __clone() {}
    
    /**
     * Prevent unserialization (Singleton)
     */
    public function __wakeup()
    {
        throw new \Exception("Cannot unserialize singleton");
    }
}
