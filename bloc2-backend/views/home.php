<?php ob_start(); ?>

<h1>Tableau de bord</h1>
<p style="color:#666;margin-bottom:25px">
    Bienvenue, <?= htmlspecialchars($_SESSION['user']['prenom']) ?>.
    Utilisez le menu en haut pour naviguer.
</p>

<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px">
    <?php if (in_array($_SESSION['user']['role'], ['preparation', 'admin'])): ?>
    <div style="background:white;border-radius:8px;padding:25px;border-left:4px solid #da1a32">
        <h3 style="margin-bottom:10px">Préparation</h3>
        <p style="color:#666;font-size:0.9rem;margin-bottom:15px">Commandes à préparer</p>
        <a href="/wakdo-back/commandes/preparer" style="color:#da1a32;font-weight:500">Voir →</a>
    </div>
    <?php endif; ?>

    <?php if (in_array($_SESSION['user']['role'], ['accueil', 'admin'])): ?>
    <div style="background:white;border-radius:8px;padding:25px;border-left:4px solid #28a745">
        <h3 style="margin-bottom:10px">Accueil</h3>
        <p style="color:#666;font-size:0.9rem;margin-bottom:15px">Commandes à remettre</p>
        <a href="/wakdo-back/commandes/remettre" style="color:#28a745;font-weight:500">Voir →</a>
    </div>
    <?php endif; ?>

    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
    <div style="background:white;border-radius:8px;padding:25px;border-left:4px solid #007bff">
        <h3 style="margin-bottom:10px">Produits</h3>
        <p style="color:#666;font-size:0.9rem;margin-bottom:15px">Gérer le catalogue</p>
        <a href="/wakdo-back/produits" style="color:#007bff;font-weight:500">Voir →</a>
    </div>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/layout/main.php';
?>
