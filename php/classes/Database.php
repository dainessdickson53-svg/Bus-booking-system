<?php
/**
 * Database Connection Class
 */

class Database {
    private $host = DB_HOST;
    private $user = DB_USER;
    private $pass = DB_PASS;
    private $dbname = DB_NAME;
    private $conn;

    /**
     * Connect to database
     */
    public function connect() {
        try {
            $this->conn = new mysqli(
                $this->host,
                $this->user,
                $this->pass,
                $this->dbname
            );

            if ($this->conn->connect_error) {
                throw new Exception('Connection Error: ' . $this->conn->connect_error);
            }

            $this->conn->set_charset('utf8mb4');
            return $this->conn;
        } catch (Exception $e) {
            error_log($e->getMessage());
            die('Database connection failed');
        }
    }

    /**
     * Get database connection
     */
    public function getConnection() {
        if (!$this->conn) {
            $this->connect();
        }
        return $this->conn;
    }

    /**
     * Execute query
     */
    public function query($sql) {
        return $this->getConnection()->query($sql);
    }

    /**
     * Prepare statement
     */
    public function prepare($sql) {
        return $this->getConnection()->prepare($sql);
    }

    /**
     * Close connection
     */
    public function closeConnection() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}