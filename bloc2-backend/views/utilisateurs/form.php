<?php ob_start(); ?>

<h1>Nouvel utilisateur</h1>

<?php if (!empty($erreur)): ?>
    <p style="background:#fbe5e1;border-left:4px solid #a23b2d;padding:10px 14px;margin-bottom:14px">
        <?= htmlspecialchars($erreur) ?>
    </p>
<?php endif; ?>

<form method="POST" style="background:white;padding:24px;border-radius:6px;max-width:480px" autocomplete="off">
    <p style="margin-bottom:14px">
        <label>Nom<br><input name="nom" required style="width:100%;padding:8px;border:1px solid #ccc"></label>
    </p>
    <p style="margin-bottom:14px">
        <label>Prénom<br><input name="prenom" required style="width:100%;padding:8px;border:1px solid #ccc"></label>
    </p>
    <p style="margin-bottom:14px">
        <label>Email<br><input type="email" name="email" required style="width:100%;padding:8px;border:1px solid #ccc"></label>
    </p>
    <p style="margin-bottom:14px">
        <label>Mot de passe (min 6 caractères)<br>
            <input type="password" name="mot_de_passe" required minlength="6" style="width:100%;padding:8px;border:1px solid #ccc">
        </label>
    </p>
    <p style="margin-bottom:18px">
        <label>Rôle<br>
            <select name="role" required style="width:100%;padding:8px;border:1px solid #ccc">
                <option value="admin">admin</option>
                <option value="preparation">preparation</option>
                <option value="accueil" selected>accueil</option>
            </select>
        </label>
    </p>
    <button style="background:#da1a32;color:white;border:0;padding:10px 22px;border-radius:4px;font-weight:600;cursor:pointer">Créer</button>
    <a href="/wakdo-back/utilisateurs" style="margin-left:14px;color:#666">Annuler</a>
</form>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/main.php';
?>
