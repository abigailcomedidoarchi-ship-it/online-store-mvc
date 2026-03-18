<?php
class Product {
    private $conn;
    public function __construct($conn){ $this->conn=$conn; }

    public function getAll(){
        return $this->conn->query("SELECT * FROM products")->fetch_all(MYSQLI_ASSOC);
    }
}