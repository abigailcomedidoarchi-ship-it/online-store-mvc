<?php
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $user;

    public function __construct($conn){
        $this->user = new User($conn);
    }

    public function login(){

        if($_SERVER['REQUEST_METHOD'] === 'POST'){
        if($this->user->login($_POST['email'], $_POST['password'])){
            header("Location: " . BASE_URL . "/");
            exit;
        } else {
            
            $_SESSION['warning'] = "Invalid email or password.";
            
            header("Location: " . BASE_URL . "/login");
            exit;
        }
    }
    include __DIR__ . '/../views/auth/login.php';
}


    public function register(){
        if($_POST){
            $this->user->register($_POST['name'], $_POST['email'], $_POST['password']);
            header("Location:" . BASE_URL . "/login"); 
            exit;
        }
        include __DIR__ . '/../views/auth/register.php';
    }

    public function logout(){
        $this->user->logout();
        header("Location:" . BASE_URL . "/login"); 
        exit;
    }
}