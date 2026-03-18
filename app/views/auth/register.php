<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="auth-wrapper">
    <div class="form-container">
        <h2>Create Account</h2>

        <form method="POST" action="<?= BASE_URL ?>/register">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Register</button>
        </form>

        <div class="auth-footer">
            <p>Already have an account?</p>
            <a href="<?= BASE_URL ?>/login" class="link">Login here</a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>