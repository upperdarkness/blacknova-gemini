<?php ob_start(); ?>

<div class="nav">
    <a href="/game">Game</a>
    <a href="/game/rankings">Rankings</a>
    <a href="/logout" style="float: right;">Logout (<?= htmlspecialchars($user['username']) ?>)</a>
</div>

<h1><?= htmlspecialchars($ship['name']) ?></h1>

<div class="grid">
    <!-- Ship Status -->
    <div class="panel">
        <h3>Ship Status</h3>

        <div>
            <strong>Credits:</strong> <?= number_format($ship['credits']) ?>
        </div>

        <div style="margin-top: 10px;">
            <strong>Hull:</strong>
            <div class="stat-bar">
                <div class="stat-bar-fill" style="width: <?= ($ship['hull'] / $ship['max_hull'] * 100) ?>%"></div>
                <div class="stat-bar-text"><?= $ship['hull'] ?> / <?= $ship['max_hull'] ?></div>
            </div>
        </div>

        <div>
            <strong>Energy:</strong>
            <div class="stat-bar">
                <div class="stat-bar-fill" style="width: <?= min(100, $ship['energy'] / 100) ?>%"></div>
                <div class="stat-bar-text"><?= $ship['energy'] ?></div>
            </div>
        </div>

        <div>
            <strong>Turns:</strong>
            <div class="stat-bar">
                <div class="stat-bar-fill" style="width: <?= min(100, $ship['turns'] / 100) ?>%"></div>
                <div class="stat-bar-text"><?= $ship['turns'] ?></div>
            </div>
        </div>

        <div style="margin-top: 15px;">
            <strong>Equipment:</strong><br>
            Engines: Level <?= $ship['engines'] ?><br>
            Weapons: Level <?= $ship['weapons'] ?><br>
            Shields: Level <?= $ship['shields'] ?><br>
            Cargo Holds: <?= $ship['cargo_holds'] ?>
        </div>

        <div style="margin-top: 15px;">
            <strong>Cargo:</strong><br>
            Ore: <?= $ship['cargo_ore'] ?><br>
            Organics: <?= $ship['cargo_organics'] ?><br>
            Equipment: <?= $ship['cargo_equipment'] ?><br>
            Total: <?= $ship['cargo_ore'] + $ship['cargo_organics'] + $ship['cargo_equipment'] ?> / <?= $ship['cargo_holds'] * 100 ?>
        </div>

        <div style="margin-top: 15px;">
            <strong>Combat Record:</strong><br>
            Kills: <?= $ship['kills'] ?><br>
            Deaths: <?= $ship['deaths'] ?>
        </div>
    </div>

    <!-- Current Sector -->
    <div class="panel">
        <h3>Sector <?= $sectorInfo['sector']['id'] ?></h3>

        <?php if ($sectorInfo['sector']['name']): ?>
            <div><strong>Name:</strong> <?= htmlspecialchars($sectorInfo['sector']['name']) ?></div>
        <?php endif; ?>

        <div><strong>Zone:</strong> <?= ucfirst($sectorInfo['sector']['zone_type']) ?></div>

        <?php if ($sectorInfo['sector']['beacon']): ?>
            <div class="success" style="margin-top: 10px;">
                <strong>Beacon:</strong> <?= htmlspecialchars($sectorInfo['sector']['beacon']) ?>
            </div>
        <?php endif; ?>

        <h4 style="margin-top: 20px;">Available Routes:</h4>
        <div style="margin-top: 10px;">
            <?php foreach ($sectorInfo['links'] as $link): ?>
                <button onclick="moveToSector(<?= $link['id'] ?>)" style="margin: 5px;">
                    Sector <?= $link['id'] ?> <?= $link['is_one_way'] ? '(One-Way)' : '' ?>
                </button>
            <?php endforeach; ?>
        </div>

        <?php if (!empty($sectorInfo['ships'])): ?>
            <h4 style="margin-top: 20px;">Ships in Sector:</h4>
            <table>
                <tr>
                    <th>Captain</th>
                    <th>Hull</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($sectorInfo['ships'] as $otherShip): ?>
                    <?php if ($otherShip['id'] != $ship['id']): ?>
                        <tr>
                            <td><?= htmlspecialchars($otherShip['username']) ?></td>
                            <td><?= $otherShip['hull'] ?> / <?= $otherShip['max_hull'] ?></td>
                            <td>
                                <button onclick="attackShip(<?= $otherShip['id'] ?>)">Attack</button>
                            </td>
                        </tr>
                    <?php endif; ?>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>

    <!-- Port (if available) -->
    <?php if ($sectorInfo['port']): ?>
        <div class="panel">
            <h3><?= htmlspecialchars($sectorInfo['port']['name']) ?></h3>
            <div><strong>Type:</strong> <?= ucfirst($sectorInfo['port']['port_type']) ?></div>

            <h4 style="margin-top: 20px;">Trading:</h4>

            <?php foreach (['ore', 'organics', 'equipment'] as $commodity): ?>
                <div style="margin-top: 15px; padding: 10px; background: #001100; border: 1px solid #0f0;">
                    <strong><?= ucfirst($commodity) ?>:</strong><br>
                    Price: <?= $sectorInfo['port'][$commodity . '_price'] ?> credits<br>
                    Stock: <?= $sectorInfo['port'][$commodity . '_stock'] ?> / <?= $sectorInfo['port'][$commodity . '_capacity'] ?><br>
                    <div style="margin-top: 10px;">
                        <input type="number" id="<?= $commodity ?>_amount" value="100" min="1" style="width: 100px;">
                        <button onclick="trade('<?= $commodity ?>', 'buy')">Buy</button>
                        <button onclick="trade('<?= $commodity ?>', 'sell')">Sell</button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Upgrades -->
    <div class="panel">
        <h3>Ship Upgrades</h3>

        <div style="margin-top: 10px;">
            <strong>Engines (Level <?= $ship['engines'] ?>)</strong><br>
            <button onclick="upgrade('engines')">Upgrade</button>
        </div>

        <div style="margin-top: 15px;">
            <strong>Weapons (Level <?= $ship['weapons'] ?>)</strong><br>
            <button onclick="upgrade('weapons')">Upgrade</button>
        </div>

        <div style="margin-top: 15px;">
            <strong>Shields (Level <?= $ship['shields'] ?>)</strong><br>
            <button onclick="upgrade('shields')">Upgrade</button>
        </div>

        <div style="margin-top: 15px;">
            <strong>Cargo Holds (<?= $ship['cargo_holds'] ?>)</strong><br>
            <button onclick="upgrade('cargo_holds')">Upgrade</button>
        </div>
    </div>
</div>

<script>
    function moveToSector(sectorId) {
        if (!confirm('Move to sector ' + sectorId + '?')) return;

        fetch('/game/move', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'sector_id=' + sectorId
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                showMessage(data.message, 'error');
            }
        });
    }

    function trade(commodity, action) {
        const amount = parseInt(document.getElementById(commodity + '_amount').value);
        if (amount <= 0) return;

        fetch('/game/trade', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `port_id=<?= $sectorInfo['port']['id'] ?? 0 ?>&commodity=${commodity}&amount=${amount}&action=${action}`
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                showMessage(data.message);
                setTimeout(() => location.reload(), 1000);
            } else {
                showMessage(data.message, 'error');
            }
        });
    }

    function attackShip(targetId) {
        if (!confirm('Attack this ship?')) return;

        fetch('/game/attack', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'target_ship_id=' + targetId
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                let msg = `Combat complete!\nDamage dealt: ${data.attacker_damage}\nDamage received: ${data.defender_damage}`;
                if (data.defender_destroyed) {
                    msg += `\n\nEnemy destroyed! Stole ${data.credits_stolen} credits!`;
                }
                alert(msg);
                location.reload();
            } else {
                showMessage(data.message, 'error');
            }
        });
    }

    function upgrade(component) {
        if (!confirm('Upgrade ' + component + '?')) return;

        fetch('/game/upgrade', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'component=' + component
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                showMessage(data.message + ' (Cost: ' + data.cost + ' credits)');
                setTimeout(() => location.reload(), 1000);
            } else {
                showMessage(data.message, 'error');
            }
        });
    }
</script>

<?php
$content = ob_get_clean();
$title = 'Game - BlackNova Traders';
require __DIR__ . '/../layout.php';
?>
