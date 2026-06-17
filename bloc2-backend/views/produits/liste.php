<?php ob_start(); ?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
    <h1>Gestion des produits</h1>
    <a href="/wakdo-back/produits/form" class="btn btn-primary" style="text-decoration:none;padding:8px 16px">+ Ajouter</a>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Catégorie</th>
        <th>Prix</th>
        <th>Disponible</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($produits as $p): ?>
    <tr>
        <td><?= $p['id'] ?></td>
        <td><?= htmlspecialchars($p['nom']) ?></td>
        <td><?= htmlspecialchars($p['categorie_nom']) ?></td>
        <td><?= number_format($p['prix'], 2, ',', '') ?> €</td>
        <td>
            <?php if ($p['disponible']): ?>
                <span class="badge badge-livree">Oui</span>
            <?php else: ?>
                <span class="badge badge-attente">Non</span>
            <?php endif; ?>
        </td>
        <td>
            <a href="/wakdo-back/produits/form?id=<?= $p['id'] ?>" class="btn btn-secondary">Modifier</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/main.php';
?>
