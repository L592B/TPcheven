<?php
// ===== Contrôleur frontal : toutes les pages passent par ce fichier =====
session_start();

require __DIR__ . '/config/config.php';
require __DIR__ . '/app/noyau/fonctions.php';

// Charge automatiquement une classe quand on s'en sert
spl_autoload_register(function (string $classe) {
    foreach (['noyau', 'modeles', 'controleurs'] as $dossier) {
        $fichier = __DIR__ . "/app/$dossier/$classe.php";
        if (is_file($fichier)) {
            require $fichier;
            return;
        }
    }
});

// Routes : adresse => [contrôleur, méthode]
$routes = [
    ''                  => ['ProduitControleur', 'index'],
    'produit'           => ['ProduitControleur', 'voir'],
    'panier'            => ['PanierControleur', 'index'],
    'panier/ajouter'    => ['PanierControleur', 'ajouter'],
    'panier/modifier'   => ['PanierControleur', 'modifier'],
    'panier/retirer'    => ['PanierControleur', 'retirer'],
    'connexion'         => ['CompteControleur', 'connexion'],
    'inscription'       => ['CompteControleur', 'inscription'],
    'deconnexion'       => ['CompteControleur', 'deconnexion'],
    'commandes'         => ['CommandeControleur', 'index'],
    'commande/valider'  => ['CommandeControleur', 'valider'],
    'admin'             => ['AdminControleur', 'index'],
    'admin/enregistrer' => ['AdminControleur', 'enregistrer'],
    'admin/supprimer'   => ['AdminControleur', 'supprimer'],
];

$route = trim($_GET['route'] ?? '', '/');

if (!isset($routes[$route])) {
    http_response_code(404);
    message('Page introuvable.');
    $route = '';
}

[$classe, $methode] = $routes[$route];

try {
    (new $classe())->$methode();
} catch (PDOException $erreur) {
    http_response_code(500);
    die('Erreur de base de données : ' . echapper($erreur->getMessage()));
}
