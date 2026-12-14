<?php /** @var array $donnees */ ?>
<h1>Mes commandes</h1>

<?php if ($donnees['commandes']): ?>
    <table class="panier">
        <thead><tr><th>N°</th><th>Date</th><th>Articles</th><th>Total</th></tr></thead>
        <tbody>
        <?php foreach ($donnees['commandes'] as $commande): ?>
            <tr>
                <td><?= $commande['id'] ?></td>
                <td><?= date('d/m/Y H:i', strtotime($commande['cree_le'])) ?></td>
                <td><?= echapper($commande['articles']) ?></td>
                <td><?= prix($commande['total']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Aucune commande pour l'instant. <a href="<?= url() ?>">Voir les produits</a></p>
<?php endif; ?>
