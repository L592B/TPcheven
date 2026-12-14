# Fourre-Tout — TP Web

Base d'un site e-commerce en PHP (PDO) + MySQL + JavaScript (fetch) + HTML/CSS.

## Installation
1. Installer XAMPP / WAMP / MAMP (Apache + MySQL).
2. Copier ce dossier dans `htdocs` (XAMPP) ou `www` (WAMP).
3. Importer `sql/schema.sql` dans phpMyAdmin (onglet Importer) : crée la base `boutique` avec des produits d'exemple.
4. Adapter les identifiants dans `config/config.php` si besoin.
5. Ouvrir http://localhost/<nom-du-dossier>/

Sans XAMPP, avec PHP et MySQL installés : `php -S localhost:8000` dans ce dossier.

## Architecture MVC
Toutes les requêtes passent par `index.php` (contrôleur frontal), qui lit le paramètre `route`
et appelle la bonne méthode du bon contrôleur. Exemple : `index.php?route=produit&id=3`
→ `ProduitControleur::voir()`.

```
index.php                 Contrôleur frontal + table des routes
config/config.php         Connexion BDD, nom du site
app/
  noyau/
    Bdd.php               Connexion PDO unique
    Controleur.php        Classe mère : afficher(), rediriger(), contrôle d'accès
    fonctions.php         echapper(), prix(), url(), jeton anti-CSRF, message()
  modeles/                MODÈLES : accès aux données (requêtes SQL)
    Produit.php  Categorie.php  Utilisateur.php  Commande.php  Panier.php (session)
  controleurs/            CONTRÔLEURS : reçoivent la requête, appellent les modèles, choisissent la vue
    ProduitControleur.php   PanierControleur.php   CompteControleur.php
    CommandeControleur.php  AdminControleur.php
  vues/                   VUES : HTML uniquement, aucune requête SQL
    gabarit/ (entete, pied)  produits/  panier/  compte/  commandes/  admin/  erreur.php
ressources/style.css      Feuille de style
img.php                   Génère les illustrations des produits (emoji en SVG)
sql/schema.sql            Tables + données d'exemple
```

Le site n'utilise plus de JavaScript : le panier fonctionne avec de simples formulaires.

| Route | Contrôleur | Rôle |
|---|---|---|
| *(vide)* | `ProduitControleur::index` | Catalogue, recherche, filtre |
| `produit` | `ProduitControleur::voir` | Fiche produit |
| `panier` | `PanierControleur::index` | Panier |
| `panier/ajouter` / `panier/modifier` / `panier/retirer` | `PanierControleur` | Gestion du panier |
| `connexion` / `inscription` / `deconnexion` | `CompteControleur` | Comptes |
| `commandes` / `commande/valider` | `CommandeControleur` | Historique, validation (transaction SQL) |
| `admin` / `admin/enregistrer` / `admin/supprimer` | `AdminControleur` | Gestion des produits |
## Compte admin de test
`admin@boutique.test` / `admin123` (créé par `sql/schema.sql`)

## Sécurité mise en place
- Requêtes préparées (anti-injection SQL)
- `htmlspecialchars` à l'affichage (anti-XSS)
- `password_hash` / `password_verify`
- Jeton CSRF sur tous les formulaires
- Page admin réservée aux comptes `est_admin = 1`
- Dossiers `app/`, `config/` et `sql/` inaccessibles depuis le navigateur sous Apache (`.htaccess`)

## Pistes d'amélioration
- Upload d'images produits
- Pagination du catalogue
