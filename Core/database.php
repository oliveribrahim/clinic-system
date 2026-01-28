<?php

namespace Core;
use PDO;

class Database
{
    public $conn;
    public $stmt;
    private PDO $pdo;

    public function __construct($config,$password = 'Oliver@123', $username = 'root')
    {
        $dsn = 'mysql:' . http_build_query($config,'',';');

        $this->conn = new PDO($dsn, $username, $password,[PDO::ATTR_DEFAULT_FETCH_MODE => PDO::   FETCH_ASSOC]);
    }

    public function query($query, $params = [])
    {
        $this->stmt = $this->conn->prepare($query);
        $this->stmt->execute($params);
        return $this;
    }

    public function get()
    {
        return $this->stmt->fetchAll();
    }

    public function first()
    {
        return $this->stmt->fetch(PDO::FETCH_ASSOC);
    }
}