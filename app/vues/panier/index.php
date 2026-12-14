<?php /** @var array $donnees */ ?>
<h1>Mon panier</h1>

<?php if (!$donnees['lignes']): ?>
    <p>Votre panier est vide. <a href="<?= url() ?>">Voir les produits</a></p>
<?php else: ?>
    <table class="panier">
        <thead><tr><th>Produit</th><th>Prix</th><th>Quantité</th><th>Sous-total</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($donnees['lignes'] as $ligne): ?>
            <tr>
                <td><?= echapper($ligne['nom']) ?></td>
                <td><?= prix($ligne['prix']) ?></td>
                <td>
                    <form method="post" action="<?= url('panier/modifier') ?>">
                        <?= champ_jeton() ?>
                        <input type="hidden" name="id" value="<?= $ligne['id'] ?>">
                        <input type="number" name="quantite" value="<?= $ligne['quantite'] ?>" min="1" max="<?= $ligne['stock'] ?>">
                        <button class="btn-lien">Mettre à jour</button>
                    </form>
                </td>
                <td><?= prix($ligne['sous_total']) ?></td>
                <td>
                    <form method="post" action="<?= url('panier/retirer') ?>">
                        <?= champ_jeton() ?>
                        <input type="hidden" name="id" value="<?= $ligne['id'] ?>">
                        <button class="btn-lien">Retirer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <p class="total">Total : <strong><?= prix($donnees['total']) ?></strong></p>

    <?php if (isset($_SESSION['utilisateur'])): ?>
        <form method="post" action="<?= url('commande/valider') ?>" class="valider">
            <?= champ_jeton() ?>
            <button class="btn">Valider la commande</button>
        </form>
    <?php else: ?>
        <p><a href="<?= url('connexion') ?>">Connectez-vous</a> pour passer commande.</p>
    <?php endif; ?>
<?php endif; ?>
