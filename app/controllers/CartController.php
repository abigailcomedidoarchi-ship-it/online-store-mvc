<?php
require_once __DIR__ . '/../models/Cart.php';
require_once __DIR__ . '/../models/Product.php';

class CartController {
    private $cart;
    private $productModel;

    public function __construct($conn){
        $this->cart = new Cart();
        $this->productModel = new Product($conn);
    }

    public function add(){
        $this->cart->add($_POST['product_id'], $_POST['quantity']);
        header("Location:" . BASE_URL . "/cart");
        exit;
    }

    public function remove(){
        $this->cart->remove($_GET['id']);
        header("Location:" . BASE_URL . "/cart");
        exit;
    }

    public function view(){
        $items = $this->cart->getCart();
        include __DIR__ . '/../views/cart/cart.php';
    }
}