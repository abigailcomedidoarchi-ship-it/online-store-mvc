<?php include __DIR__ . '/../partials/header.php'; ?>

<section class="shop-header">
    <h1>Our Products</h1>
    <p class="subtitle">Experience the best in quality and design.</p>
</section>

<?php if(!empty($products)): ?>
    <div class="product-grid">
        <?php foreach($products as $p): ?>
            <div class="product-card">
                <div class="product-image-wrapper">
                    <img src="<?= BASE_URL ?>/assets/images/product.jpg" alt="<?= htmlspecialchars($p['name']) ?>">
                </div>
                <div class="product-info">
                    <h3><?= htmlspecialchars($p['name']) ?></h3>
                    <p class="description"><?= htmlspecialchars($p['description']) ?></p>
                    <p class="price-tag">₱<?= number_format($p['price'], 2) ?></p>

                    <form method="POST" action="<?= BASE_URL ?>/cart/add" class="add-to-cart-form">
                        <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                        <div class="qty-wrapper">
                            <span>Qty:</span>
                            <input type="number" name="quantity" value="1" min="1">
                        </div>
                        <button type="submit">Add to Cart</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="empty-state">
        <p>No products available right now.</p>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/../partials/footer.php'; ?>