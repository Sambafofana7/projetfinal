<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Wakdo Admin</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }
        nav {
            background: #DA1A32;
            color: white;
            padding: 15px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        nav .logo { font-weight: bold; font-size: 1.3rem; }
        nav a { color: white; text-decoration: none; margin-left: 20px; }
        nav a:hover { text-decoration: underline; }
        .container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 20px;
        }
        h1 { margin-bottom: 20px; font-size: 1.4rem; }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }
        th { background: #DA1A32; color: white; padding: 12px 15px; text-align: left; }
        td { padding: 10px 15px; border-bottom: 1px solid #eee; font-size: 0.9rem; }
        .badge { padding: 3px 10px; border-radius: 12px; font-size: 0.8rem; }
        .badge-attente { background: #fff3cd; color: #856404; }
        .badge-preparee { background: #d1ecf1; color: #0c5460; }
        .badge-livree { background: #d4edda; color: #155724; }
        .btn { padding: 7px 16px; border: none; border-radius: 5px; cursor: pointer; }
        .btn-primary { background: #da1a32; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
    </style>
</head>
<body>

<nav>
    <span class="logo">WAKDO Admin</span>
    <div>
        <?php if (isset($_SESSION['user'])): ?>
            <span style="font-size:0.85rem;opacity:0.8">
                Bonjour <?= htmlspecialchars($_SESSION['user']['prenom']) ?>
                (<?= $_SESSION['user']['role'] ?>)
            </span>
            <a href="/wakdo-back/commandes/preparer">Préparation</a>
            <a href="/wakdo-back/commandes/remettre">Accueil</a>
            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                <a href="/wakdo-back/produits">Produits</a>
            <?php endif; ?>
            <a href="/wakdo-back/logout">Déconnexion</a>
        <?php endif; ?>
    </div>
</nav>

<div class="container">
    <?= $content ?? '' ?>
</div>

</body>
</html>
