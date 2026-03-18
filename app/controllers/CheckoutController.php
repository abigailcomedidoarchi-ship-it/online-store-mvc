<?php
require_once __DIR__ . '/../models/Cart.php';
require_once __DIR__ . '/../models/Order.php';

class CheckoutController {
    private $cart;
    private $order;

    public function __construct($conn){
        $this->cart = new Cart();
        $this->order = new Order($conn);
    }

    public function process(){
        
        if(!isset($_SESSION['user'])){
            $_SESSION['warning'] = "You must login or register before checking out.";
            
            header("Location:" . BASE_URL . "/login");
            exit;
        }

        $cart_items = $this->cart->getCart();
        if(!$cart_items) die("Cart is empty");

        $total = 0;
        foreach($cart_items as $id=>$qty){
            $product = $GLOBALS['conn']->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
            $total += $product['price'] * $qty;
        }

        
        $user_id = $_SESSION['user']['id'];
        $order_id = $this->order->create($user_id, $total, $cart_items);

        $amount = $total * 100; 
        $data = [
            "data" => [
                "attributes" => [
                    "line_items" => [
                        ["name"=>"Order #$order_id","amount"=>$amount,"currency"=>"PHP","quantity"=>1]
                    ],
                    "payment_method_types" => ["gcash","card"],
                    "success_url" => BASE_URL . "/orders/success/$order_id",
                    "cancel_url" => BASE_URL . "/cart"
                ]
            ]
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.paymongo.com/v1/checkout_sessions");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERPWD, PAYMONGO_SECRET . ":");
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        $response = curl_exec($ch);
        $result = json_decode($response, true);

        header("Location: " . $result['data']['attributes']['checkout_url']);
        exit;
    }
}