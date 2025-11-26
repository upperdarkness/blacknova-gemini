<?php ob_start(); ?>

<h1>BlackNova Traders</h1>

<div style="margin: 40px 0;">
    <h2>Welcome to the Galaxy</h2>
    <p>BlackNova Traders is a space trading and combat game where you navigate the galaxy, trade commodities, upgrade your ship, and battle other players.</p>

    <h3 style="margin-top: 30px;">Features:</h3>
    <ul style="margin-left: 30px; margin-top: 10px;">
        <li>Explore 100+ sectors across the galaxy</li>
        <li>Trade commodities at ports for profit</li>
        <li>Upgrade your ship with better weapons, engines, and shields</li>
        <li>Engage in combat with other players</li>
        <li>Compete for the top ranking</li>
    </ul>

    <div style="margin-top: 40px;">
        <a href="/login" style="display: inline-block; background: #003300; border: 1px solid #0f0; padding: 15px 30px; margin-right: 20px;">Login</a>
        <a href="/register" style="display: inline-block; background: #003300; border: 1px solid #0f0; padding: 15px 30px;">Register</a>
    </div>
</div>

<?php
$content = ob_get_clean();
$title = 'BlackNova Traders';
require __DIR__ . '/layout.php';
?>
