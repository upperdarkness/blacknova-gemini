<?php ob_start(); ?>

<h1>Register</h1>

<?php if (isset($error)): ?>
    <div class="error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" action="/register" style="max-width: 400px; margin-top: 30px;">
    <div>
        <label>Username:</label>
        <input type="text" name="username" required autofocus minlength="3">
    </div>

    <div>
        <label>Email:</label>
        <input type="email" name="email" required>
    </div>

    <div>
        <label>Password:</label>
        <input type="password" name="password" required minlength="6">
    </div>

    <div style="margin-top: 20px;">
        <input type="submit" value="Register">
    </div>

    <div style="margin-top: 20px;">
        <a href="/login">Already have an account? Login here</a>
    </div>
</form>

<?php
$content = ob_get_clean();
$title = 'Register - BlackNova Traders';
require __DIR__ . '/../layout.php';
?>
