<?php /** @var array $donnees */ ?>
<form method="post" action="<?= url('connexion') ?>" class="formulaire">
    <h1>Connexion</h1>
    <?= champ_jeton() ?>
    <?php if ($donnees['erreur']): ?><p class="alerte"><?= echapper($donnees['erreur']) ?></p><?php endif; ?>
    <label>Email <input type="email" name="email" required value="<?= echapper($_POST['email'] ?? '') ?>"></label>
    <label>Mot de passe <input type="password" name="mot_de_passe" required></label>
    <button class="btn">Se connecter</button>
    <p>Pas de compte ? <a href="<?= url('inscription') ?>">Inscription</a></p>
</form>
