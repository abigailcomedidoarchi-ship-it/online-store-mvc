<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="cart-container">
    <div class="cart-header">
        <h1>Review Your Cart</h1>
    </div>

    <?php if(!empty($items)): ?>
        <div class="cart-items-list">
            <?php 
            $total = 0; 
            foreach($items as $id=>$qty): 
                $p = $GLOBALS['conn']->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
                $subtotal = $p['price'] * $qty;
                $total += $subtotal;
            ?>
            <div class="cart-item">
                <div class="item-details">
                    <h3><?= htmlspecialchars($p['name']) ?></h3>
                    <p class="item-meta">₱<?= number_format($p['price'], 2) ?> x <?= $qty ?></p>
                </div>
                <div class="item-actions">
                    <span class="subtotal">₱<?= number_format($subtotal, 2) ?></span>
                    <a href="<?= BASE_URL ?>/cart/remove?id=<?= $id ?>" class="remove-btn">Remove</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="cart-summary">
            <div class="total-row">
                <span>Total</span>
                <span class="final-price">₱<?= number_format($total, 2) ?></span>
            </div>
            <form method="POST" action="<?= BASE_URL ?>/checkout/process">
                <button type="submit" class="checkout-btn">Proceed to Checkout</button>
            </form>
        </div>

    <?php else: ?>
        <div class="empty-cart">
            <p>Your bag is empty.</p>
            <a href="<?= BASE_URL ?>/" class="button">Start Shopping</a>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>