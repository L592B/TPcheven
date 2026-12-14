<?php
class PanierControleur extends Controleur
{
    public function index(): void
    {
        [$lignes, $total] = Panier::detail();
        $this->afficher('panier/index', ['titre' => 'Mon panier', 'lignes' => $lignes, 'total' => $total]);
    }

    // Ajoute un produit (formulaire du catalogue ou de la fiche produit)
    public function ajouter(): void
    {
        $this->exigerPost();
        $produit = $this->produitDuFormulaire();
        $quantite = max(1, (int) ($_POST['quantite'] ?? 1));

        Panier::definir($produit['id'], Panier::quantite($produit['id']) + $quantite, $produit['stock']);
        message('Produit ajouté au panier.');
        $this->rediriger('panier');
    }

    // Change la quantité d'une ligne du panier
    public function modifier(): void
    {
        $this->exigerPost();
        $produit = $this->produitDuFormulaire();

        Panier::definir($produit['id'], (int) ($_POST['quantite'] ?? 1), $produit['stock']);
        $this->rediriger('panier');
    }

    public function retirer(): void
    {
        $this->exigerPost();
        Panier::retirer((int) ($_POST['id'] ?? 0));
        $this->rediriger('panier');
    }

    // Retrouve le produit désigné par le champ « id » du formulaire
    private function produitDuFormulaire(): array
    {
        $produit = Produit::trouver((int) ($_POST['id'] ?? 0));
        if (!$produit) {
            message('Produit introuvable.');
            $this->rediriger('');
        }
        return $produit;
    }
}
