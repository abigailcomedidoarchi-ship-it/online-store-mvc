<?php

require_once __DIR__ . '/../models/Product.php';

class ProductController {
    private $model;
    public function __construct($conn){ $this->model=new Product($conn); }

    public function index(){
        $products=$this->model->getAll();
        include '../app/views/products/index.php';
    }
}