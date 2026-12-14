<?php /** @var array $donnees */ ?>
<?php if (!$donnees['categorieId'] && $donnees['recherche'] === ''): ?>
<section class="hero">
    <h1>Des essentiels simples et de qualité</h1>
    <p>Vêtements, accessoires et objets pour la maison. Livraison offerte dès 50 €.</p>
</section>
<?php endif; ?>

<h2 class="titre-section">Nos produits <span>(<?= count($donnees['produits']) ?>)</span></h2>

<form class="filtres" method="get" action="index.php">
    <input type="text" name="q" placeholder="Rechercher..." value="<?= echapper($donnees['recherche']) ?>">
    <select name="cat">
        <option value="0">Toutes les catégories</option>
        <?php foreach ($donnees['categories'] as $categorie): ?>
            <option value="<?= $categorie['id'] ?>" <?= $categorie['id'] == $donnees['categorieId'] ? 'selected' : '' ?>><?= echapper($categorie['nom']) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Filtrer</button>
</form>

<div class="grille">
    <?php foreach ($donnees['produits'] as $produit): ?>
        <article class="carte">
            <a href="<?= url('produit', ['id' => $produit['id']]) ?>"><img src="<?= echapper($produit['image']) ?>" alt="<?= echapper($produit['nom']) ?>"></a>
            <h2><a href="<?= url('produit', ['id' => $produit['id']]) ?>"><?= echapper($produit['nom']) ?></a></h2>
            <p class="prix"><?= prix($produit['prix']) ?>
                <?php if ($produit['stock'] > 0 && $produit['stock'] < 5): ?><span class="badge">Plus que <?= $produit['stock'] ?> !</span><?php endif; ?>
            </p>
            <form method="post" action="<?= url('panier/ajouter') ?>">
                <?= champ_jeton() ?>
                <input type="hidden" name="id" value="<?= $produit['id'] ?>">
                <button class="btn" <?= $produit['stock'] < 1 ? 'disabled' : '' ?>>
                    <?= $produit['stock'] < 1 ? 'Rupture' : 'Ajouter au panier' ?>
                </button>
            </form>
        </article>
    <?php endforeach; ?>
    <?php if (!$donnees['produits']): ?><p>Aucun produit trouvé.</p><?php endif; ?>
</div>
