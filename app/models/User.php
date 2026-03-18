<?php

class User {
    private $conn;
    public function __construct($conn){ $this->conn = $conn; }

    public function register($name,$email,$password){
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->conn->prepare("INSERT INTO users(name,email,password) VALUES(?,?,?)");
        $stmt->bind_param("sss",$name,$email,$hash);
        return $stmt->execute();
    }

    public function login($email,$password){
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email=?");
        $stmt->bind_param("s",$email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if($user && password_verify($password,$user['password'])){
            $_SESSION['user'] = $user;
            return true;
        }
        return false;
    }

    public function logout(){
        session_destroy();
    }
}
