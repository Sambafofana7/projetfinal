<?php ob_start(); ?>

<h1>Utilisateurs</h1>
<p style="margin-bottom:20px">
    <a href="/wakdo-back/utilisateurs/creer" style="background:#da1a32;color:white;padding:10px 18px;border-radius:5px;text-decoration:none;font-weight:600">+ Nouvel utilisateur</a>
</p>

<table style="width:100%;background:white;border-collapse:collapse">
    <thead>
        <tr style="background:#f5f5f5;text-align:left">
            <th style="padding:10px 12px">Nom</th>
            <th style="padding:10px 12px">Prénom</th>
            <th style="padding:10px 12px">Email</th>
            <th style="padding:10px 12px">Rôle</th>
            <th style="padding:10px 12px">Créé le</th>
            <th style="padding:10px 12px"></th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($users as $u): ?>
        <tr style="border-bottom:1px solid #eee">
            <td style="padding:10px 12px"><?= htmlspecialchars($u['nom']) ?></td>
            <td style="padding:10px 12px"><?= htmlspecialchars($u['prenom']) ?></td>
            <td style="padding:10px 12px"><?= htmlspecialchars($u['email']) ?></td>
            <td style="padding:10px 12px"><?= htmlspecialchars($u['role']) ?></td>
            <td style="padding:10px 12px"><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
            <td style="padding:10px 12px">
                <?php if ((int) $u['id'] !== (int) $_SESSION['user']['id']): ?>
                    <a href="/wakdo-back/utilisateurs/supprimer?id=<?= (int) $u['id'] ?>"
                       onclick="return confirm('Supprimer cet utilisateur ?')"
                       style="color:#a23b2d">Supprimer</a>
                <?php else: ?>
                    <em style="color:#999">vous</em>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/main.php';
?>
