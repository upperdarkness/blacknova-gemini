<?php ob_start(); ?>

<h1>Error</h1>

<div class="error">
    <?= htmlspecialchars($message ?? 'An error occurred') ?>
</div>

<div style="margin-top: 20px;">
    <a href="/">Go Home</a>
</div>

<?php
$content = ob_get_clean();
$title = 'Error - BlackNova Traders';
require __DIR__ . '/../layout.php';
?>
