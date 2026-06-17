<?php ob_start(); ?>

<h1>Commandes à préparer</h1>

<?php if (empty($commandes)): ?>
    <p style="color:#666">Aucune commande en attente.</p>
<?php else: ?>
    <table>
        <tr>
            <th>#</th>
            <th>Client</th>
            <th>Type</th>
            <th>Contenu</th>
            <th>Heure</th>
            <th>Action</th>
        </tr>
        <?php foreach ($commandes as $c): ?>
        <tr>
            <td><?= $c['id'] ?></td>
            <td><strong><?= htmlspecialchars($c['numero_client']) ?></strong></td>
            <td><?= $c['type_commande'] === 'sur_place' ? 'Sur place' : 'À emporter' ?></td>
            <td style="font-size:0.85rem;color:#555"><?= htmlspecialchars($c['detail']) ?></td>
            <td><?= date('H:i', strtotime($c['created_at'])) ?></td>
            <td>
                <form method="POST">
                    <input type="hidden" name="id" value="<?= $c['id'] ?>">
                    <button type="submit" class="btn btn-primary">Prête ✓</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/main.php';
?>
