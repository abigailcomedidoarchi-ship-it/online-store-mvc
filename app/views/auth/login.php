<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="auth-wrapper">
    <div class="form-container">
        <h2>Welcome Back</h2>
        
        <form method="POST" action="<?= BASE_URL ?>/login">
            <?php if(isset($_SESSION['warning'])): ?>
    <div class="error-box" style="text-align: center; margin-bottom: 15px;">
        <?= htmlspecialchars($_SESSION['warning']) ?>
    </div>
    <?php unset($_SESSION['warning']); ?>
<?php endif; ?>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            
            <button type="submit">Login</button>
        </form>

        <div class="auth-footer">
            <p>Don't have an account?</p>
            <a href="<?= BASE_URL ?>/register" class="link">Register here</a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>