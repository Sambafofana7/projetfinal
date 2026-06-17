<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - Wakdo</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: Arial, sans-serif; background: #da1a32; min-height:100vh; display:flex; align-items:center; justify-content:center; }
        .login-box { background: white; border-radius: 10px; padding: 40px; width: 360px; }
        h1 { text-align:center; color: #da1a32; margin-bottom: 30px; font-size: 1.8rem; }
        label { display: block; margin-bottom: 5px; font-size: 0.9rem; color: #555; }
        input { width: 100%; padding: 10px 12px; border: 1px solid #ddd; border-radius: 6px; margin-bottom: 18px; font-size: 0.95rem; }
        button { width: 100%; background: #da1a32; color: white; border: none; padding: 12px; border-radius: 6px; font-size: 1rem; cursor: pointer; }
        .erreur { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 0.9rem; }
    </style>
</head>
<body>
<div class="login-box">
    <h1>WAKDO</h1>
    <?php if (!empty($erreur)): ?>
        <div class="erreur"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>
    <form method="POST">
        <label>Email</label>
        <input type="email" name="email" required autofocus>
        <label>Mot de passe</label>
        <input type="password" name="mot_de_passe" required>
        <button type="submit">Se connecter</button>
    </form>
</div>
</body>
</html>
