<?php /** @var array $donnees */ ?>
<form method="post" action="<?= url('inscription') ?>" class="formulaire">
    <h1>Inscription</h1>
    <?= champ_jeton() ?>
    <?php if ($donnees['erreur']): ?><p class="alerte"><?= echapper($donnees['erreur']) ?></p><?php endif; ?>
    <label>Nom <input type="text" name="nom" required value="<?= echapper($_POST['nom'] ?? '') ?>"></label>
    <label>Email <input type="email" name="email" required value="<?= echapper($_POST['email'] ?? '') ?>"></label>
    <label>Mot de passe <input type="password" name="mot_de_passe" required minlength="6"></label>
    <button class="btn">Créer mon compte</button>
    <p>Déjà inscrit ? <a href="<?= url('connexion') ?>">Connexion</a></p>
</form>
