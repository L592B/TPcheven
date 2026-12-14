<?php /** @var array $donnees */ ?>
<div class="formulaire">
    <h1><?= echapper($donnees['titre']) ?></h1>
    <p><?= echapper($donnees['texte']) ?></p>
    <p><a href="<?= url() ?>">Retour au catalogue</a></p>
</div>
