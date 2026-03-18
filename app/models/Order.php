<?php
class Order {
    private $conn;
    public function __construct($conn){ $this->conn=$conn; }

    public function create($user_id,$total,$cart){
        $stmt=$this->conn->prepare("INSERT INTO orders(user_id,total_amount) VALUES(?,?)");
        $stmt->bind_param("id",$user_id,$total);
        $stmt->execute();

        $order_id=$stmt->insert_id;

        foreach($cart as $id=>$qty){
            $p=$this->conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
            $stmt2=$this->conn->prepare("INSERT INTO order_items(order_id,product_id,quantity,price) VALUES(?,?,?,?)");
            $stmt2->bind_param("iiid",$order_id,$id,$qty,$p['price']);
            $stmt2->execute();
        }

        return $order_id;
    }

    public function updateStatus($id,$status,$ref){
        $stmt=$this->conn->prepare("UPDATE orders SET payment_status=?,payment_reference=? WHERE id=?");
        $stmt->bind_param("ssi",$status,$ref,$id);
        $stmt->execute();
    }
}