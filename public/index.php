<?php
require '../config/config.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);


if (preg_match('/^\/online_store_mvc\/public\/orders\/success\/(\d+)$/', $uri, $matches)) {
    $order_id = $matches[1];
    include '../app/views/orders/success.php';
    exit;
}

switch($uri){
    case '/online_store_mvc/public/':
    case '/online_store_mvc/public':
    case '/':
        require '../app/controllers/ProductController.php';
        (new ProductController($conn))->index();
        break;

    case '/online_store_mvc/public/login':
        require '../app/controllers/AuthController.php';
        (new AuthController($conn))->login();
        break;

    case '/online_store_mvc/public/register':
        require '../app/controllers/AuthController.php';
        (new AuthController($conn))->register();
        break;

    case '/online_store_mvc/public/logout':
        require '../app/controllers/AuthController.php';
        (new AuthController($conn))->logout();
        break;

    case '/online_store_mvc/public/cart':
        require '../app/controllers/CartController.php';
        (new CartController($conn))->view();
        break;

    case '/online_store_mvc/public/cart/add':
        require '../app/controllers/CartController.php';
        (new CartController($conn))->add();
        break;

    case '/online_store_mvc/public/cart/remove':
        require '../app/controllers/CartController.php';
        (new CartController($conn))->remove();
        break;

    case '/online_store_mvc/public/checkout/process':
        require '../app/controllers/CheckoutController.php';
        (new CheckoutController($conn))->process();
        break;

    default:
        http_response_code(404);
        echo "404 Not Found";
        break;
}