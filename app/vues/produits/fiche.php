<?php /** @var array $donnees */ ?>
<div class="fiche">
    <img src="<?= echapper($donnees['produit']['image']) ?>" alt="<?= echapper($donnees['produit']['nom']) ?>">
    <div>
        <p class="tag"><?= echapper($donnees['produit']['categorie']) ?></p>
        <h1><?= echapper($donnees['produit']['nom']) ?></h1>
        <p class="prix"><?= prix($donnees['produit']['prix']) ?></p>
        <p><?= nl2br(echapper($donnees['produit']['description'])) ?></p>
        <p><?= $donnees['produit']['stock'] > 0 ? $donnees['produit']['stock'] . ' en stock' : 'Rupture de stock' ?></p>
        <?php if ($donnees['produit']['stock'] > 0): ?>
            <form method="post" action="<?= url('panier/ajouter') ?>">
                <?= champ_jeton() ?>
                <input type="hidden" name="id" value="<?= $donnees['produit']['id'] ?>">
                <input type="number" name="quantite" value="1" min="1" max="<?= $donnees['produit']['stock'] ?>">
                <button class="btn">Ajouter au panier</button>
            </form>
        <?php endif; ?>
    </div>
</div>
