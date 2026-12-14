<?php
class ProduitControleur extends Controleur
{
    // Catalogue avec recherche et filtre par catégorie
    public function index(): void
    {
        $categorieId = (int) ($_GET['cat'] ?? 0);
        $recherche = trim($_GET['q'] ?? '');

        $this->afficher('produits/index', [
            'titre' => 'Catalogue',
            'categories' => Categorie::toutes(),
            'produits' => Produit::rechercher($categorieId, $recherche),
            'categorieId' => $categorieId,
            'recherche' => $recherche,
        ]);
    }

    // Fiche d'un produit
    public function voir(): void
    {
        $produit = Produit::trouver((int) ($_GET['id'] ?? 0));
        if (!$produit) {
            http_response_code(404);
            $this->afficher('erreur', ['titre' => 'Produit introuvable', 'texte' => "Ce produit n'existe pas."]);
            return;
        }
        $this->afficher('produits/fiche', ['titre' => $produit['nom'], 'produit' => $produit]);
    }
}
