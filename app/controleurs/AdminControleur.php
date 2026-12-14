<?php
// Espace admin : ajouter, modifier et supprimer des produits
class AdminControleur extends Controleur
{
    private const PRODUIT_VIDE = ['id' => 0, 'nom' => '', 'description' => '', 'prix' => '', 'stock' => 0, 'image' => '', 'categorie_id' => null];

    public function index(): void
    {
        $this->exigerAdmin();
        $aModifier = isset($_GET['modifier']) ? (Produit::trouver((int) $_GET['modifier']) ?? self::PRODUIT_VIDE) : self::PRODUIT_VIDE;
        $this->afficherAdmin($aModifier);
    }

    public function enregistrer(): void
    {
        $this->exigerAdmin();
        $this->exigerPost();

        $id = (int) ($_POST['id'] ?? 0);
        $produit = [
            'nom' => trim($_POST['nom'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'prix' => (float) str_replace(',', '.', $_POST['prix'] ?? '0'),
            'stock' => max(0, (int) ($_POST['stock'] ?? 0)),
            'image' => trim($_POST['image'] ?? ''),
            'categorie_id' => ((int) ($_POST['categorie_id'] ?? 0)) ?: null,
        ];

        if ($produit['nom'] === '' || $produit['prix'] <= 0) {
            $this->afficherAdmin(['id' => $id] + $produit, 'Le nom et un prix positif sont obligatoires.');
            return;
        }

        if ($id) {
            Produit::modifier($id, $produit);
            message('Produit modifié.');
        } else {
            Produit::creer($produit);
            message('Produit ajouté.');
        }
        $this->rediriger('admin');
    }

    public function supprimer(): void
    {
        $this->exigerAdmin();
        $this->exigerPost();

        try {
            Produit::supprimer((int) ($_POST['id'] ?? 0));
            message('Produit supprimé.');
        } catch (PDOException $erreur) {
            // Le produit apparaît dans une commande : la clé étrangère bloque la suppression
            message('Impossible de supprimer un produit déjà commandé. Mettez son stock à 0.');
        }
        $this->rediriger('admin');
    }

    private function afficherAdmin(array $aModifier, string $erreur = ''): void
    {
        $this->afficher('admin/index', [
            'titre' => 'Administration',
            'aModifier' => $aModifier,
            'erreur' => $erreur,
            'categories' => Categorie::toutes(),
            'produits' => Produit::rechercher(),
            'statistiques' => Commande::statistiques(),
        ]);
    }
}
