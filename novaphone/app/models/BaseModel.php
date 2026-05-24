<?php
class BaseModel
{
    protected $conn;
    protected $table;

    public function __construct()
    {
        $this->conn = (new Database())->connect();
    }

    public function getAll()
    {
        return $this->conn->query("SELECT * FROM {$this->table}")->fetchAll();
    }
}