<?php /** @var array $donnees */ ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($donnees['titre']) ? echapper($donnees['titre']) . ' — ' : '' ?><?= NOM_SITE ?></title>
    <link rel="stylesheet" href="ressources/style.css">
</head>
<body>
<header class="topbar">
    <a href="<?= url() ?>" class="logo"><?= NOM_SITE ?></a>
    <nav>
        <a href="<?= url() ?>">Produits</a>
        <?php if (isset($_SESSION['utilisateur'])): ?>
            <?php if (est_admin()): ?><a href="<?= url('admin') ?>">Admin</a><?php endif; ?>
            <a href="<?= url('commandes') ?>">Mes commandes</a>
            <span>Bonjour <?= echapper($_SESSION['utilisateur']['nom']) ?></span>
            <a href="<?= url('deconnexion') ?>">Déconnexion</a>
        <?php else: ?>
            <a href="<?= url('connexion') ?>">Connexion</a>
            <a href="<?= url('inscription') ?>">Inscription</a>
        <?php endif; ?>
        <a href="<?= url('panier') ?>" class="cart-link">Panier <span><?= Panier::nbArticles() ?></span></a>
    </nav>
</header>
<main class="container">
<?php if ($texte = message()): ?><p class="alerte succes"><?= echapper($texte) ?></p><?php endif; ?>
