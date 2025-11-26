<?php ob_start(); ?>

<div class="nav">
    <a href="/game">Game</a>
    <a href="/game/rankings">Rankings</a>
    <a href="/logout" style="float: right;">Logout (<?= htmlspecialchars($user['username']) ?>)</a>
</div>

<h1>Player Rankings</h1>

<table>
    <tr>
        <th>Rank</th>
        <th>Captain</th>
        <th>Total Worth</th>
        <th>Credits</th>
        <th>Kills</th>
        <th>Deaths</th>
    </tr>
    <?php $rank = 1; ?>
    <?php foreach ($topPlayers as $player): ?>
        <tr>
            <td><?= $rank++ ?></td>
            <td><?= htmlspecialchars($player['username']) ?></td>
            <td><?= number_format($player['total_worth']) ?></td>
            <td><?= number_format($player['credits']) ?></td>
            <td><?= $player['kills'] ?></td>
            <td><?= $player['deaths'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<div style="margin-top: 20px;">
    <a href="/game">Back to Game</a>
</div>

<?php
$content = ob_get_clean();
$title = 'Rankings - BlackNova Traders';
require __DIR__ . '/../layout.php';
?>
