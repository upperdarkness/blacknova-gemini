<?php ob_start(); ?>

<h1>Login</h1>

<?php if (isset($error)): ?>
    <div class="error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" action="/login" style="max-width: 400px; margin-top: 30px;">
    <div>
        <label>Username:</label>
        <input type="text" name="username" required autofocus>
    </div>

    <div>
        <label>Password:</label>
        <input type="password" name="password" required>
    </div>

    <div style="margin-top: 20px;">
        <input type="submit" value="Login">
    </div>

    <div style="margin-top: 20px;">
        <a href="/register">Don't have an account? Register here</a>
    </div>
</form>

<?php
$content = ob_get_clean();
$title = 'Login - BlackNova Traders';
require __DIR__ . '/../layout.php';
?>
