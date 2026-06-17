<?php
// form produit
$titre = isset($produit) ? 'Modifier le produit' : 'Nouveau produit';
ob_start();
?>
<h2><?= $titre ?></h2>

<form method="POST" class="form-bloc">
    <?php if (isset($produit)): ?>
        <input type="hidden" name="id" value="<?= $produit['id'] ?>">
    <?php endif; ?>

    <div class="champ">
        <label>Nom</label>
        <input type="text" name="nom" value="<?= $produit['nom'] ?? '' ?>" required>
    </div>

    <div class="champ">
        <label>Description</label>
        <input type="text" name="description" value="<?= $produit['description'] ?? '' ?>">
    </div>

    <div class="champ">
        <label>Prix (€)</label>
        <input type="number" name="prix" step="0.01" min="0" value="<?= $produit['prix'] ?? '' ?>" required>
    </div>

    <div class="champ">
        <label>Catégorie</label>
        <select name="categorie_id" required>
            <option value="">-- choisir --</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= (isset($produit) && $produit['categorie_id'] == $cat['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="champ">
        <label>Disponible</label>
        <select name="disponible">
            <option value="1" <?= (!isset($produit) || $produit['disponible']) ? 'selected' : '' ?>>Oui</option>
            <option value="0" <?= (isset($produit) && !$produit['disponible']) ? 'selected' : '' ?>>Non</option>
        </select>
    </div>

    <div style="margin-top:16px">
        <button type="submit" class="btn-submit">Enregistrer</button>
        <a href="/produits" class="btn-annuler">Annuler</a>
    </div>
</form>

<?php
$contenu = ob_get_clean();
require ROOT . '/views/layout/main.php';
