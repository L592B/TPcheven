<?php /** @var array $donnees */ ?>
<h1>Administration</h1>
<div class="stats">
    <div><strong><?= count($donnees['produits']) ?></strong> produits</div>
    <div><strong><?= $donnees['statistiques']['nb'] ?></strong> commandes</div>
    <div><strong><?= prix($donnees['statistiques']['ca']) ?></strong> de chiffre d'affaires</div>
</div>

<form method="post" action="<?= url('admin/enregistrer') ?>" class="formulaire large">
    <h2><?= $donnees['aModifier']['id'] ? 'Modifier « ' . echapper($donnees['aModifier']['nom']) . ' »' : 'Ajouter un produit' ?></h2>
    <?php if ($donnees['erreur']): ?><p class="alerte"><?= echapper($donnees['erreur']) ?></p><?php endif; ?>
    <?= champ_jeton() ?>
    <input type="hidden" name="id" value="<?= (int) $donnees['aModifier']['id'] ?>">
    <label>Nom <input type="text" name="nom" required value="<?= echapper($donnees['aModifier']['nom']) ?>"></label>
    <label>Description <textarea name="description" rows="3"><?= echapper($donnees['aModifier']['description']) ?></textarea></label>
    <div class="ligne">
        <label>Prix (€) <input type="number" name="prix" step="0.01" min="0.01" required value="<?= echapper($donnees['aModifier']['prix']) ?>"></label>
        <label>Stock <input type="number" name="stock" min="0" value="<?= (int) $donnees['aModifier']['stock'] ?>"></label>
        <label>Catégorie
            <select name="categorie_id">
                <option value="0">Aucune</option>
                <?php foreach ($donnees['categories'] as $categorie): ?>
                    <option value="<?= $categorie['id'] ?>" <?= $categorie['id'] == $donnees['aModifier']['categorie_id'] ? 'selected' : '' ?>><?= echapper($categorie['nom']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
    </div>
    <label>Image (URL, ou img.php?e=🎁&amp;c=dceee7 pour une icône) <input type="text" name="image" value="<?= echapper($donnees['aModifier']['image']) ?>"></label>
    <div>
        <button class="btn"><?= $donnees['aModifier']['id'] ? 'Enregistrer' : 'Ajouter' ?></button>
        <?php if ($donnees['aModifier']['id']): ?><a href="<?= url('admin') ?>">Annuler</a><?php endif; ?>
    </div>
</form>

<table class="panier">
    <thead><tr><th>Produit</th><th>Catégorie</th><th>Prix</th><th>Stock</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($donnees['produits'] as $produit): ?>
        <tr>
            <td><?= echapper($produit['nom']) ?></td>
            <td><?= echapper($produit['categorie'] ?? '—') ?></td>
            <td><?= prix($produit['prix']) ?></td>
            <td class="<?= $produit['stock'] < 5 ? 'stock-bas' : '' ?>"><?= $produit['stock'] ?></td>
            <td class="actions">
                <a href="<?= url('admin', ['modifier' => $produit['id']]) ?>">Modifier</a>
                <form method="post" action="<?= url('admin/supprimer') ?>" onsubmit="return confirm('Supprimer ce produit ?')">
                    <?= champ_jeton() ?>
                    <button class="btn-lien" name="id" value="<?= $produit['id'] ?>">Supprimer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
