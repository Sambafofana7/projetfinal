<?php ob_start(); ?>

<h1>Commandes à remettre</h1>

<?php if (empty($commandes)): ?>
    <p style="color:#666">Aucune commande prête à remettre.</p>
<?php else: ?>
    <table>
        <tr>
            <th>#</th>
            <th>Numéro client</th>
            <th>Type</th>
            <th>Total</th>
            <th>Action</th>
        </tr>
        <?php foreach ($commandes as $c): ?>
        <tr>
            <td><?= $c['id'] ?></td>
            <td><strong style="font-size:1.1rem"><?= htmlspecialchars($c['numero_client']) ?></strong></td>
            <td><?= $c['type_commande'] === 'sur_place' ? 'Sur place' : 'À emporter' ?></td>
            <td><?= number_format($c['total'], 2, ',', '') ?> €</td>
            <td>
                <form method="POST">
                    <input type="hidden" name="id" value="<?= $c['id'] ?>">
                    <button type="submit" class="btn btn-primary">Remis ✓</button>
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
