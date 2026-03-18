<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Store</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<header>
    <div class="header-content">
        <h1>My Online Store</h1>
        <nav>
            <a href="<?= BASE_URL ?>">Home</a>
            <a href="<?= BASE_URL ?>/cart">Cart</a>
            <?php if(isset($_SESSION['user'])): ?>
                <a href="<?= BASE_URL ?>/logout">Logout</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/login">Login</a>
                <a href="<?= BASE_URL ?>/register">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<div class="container">