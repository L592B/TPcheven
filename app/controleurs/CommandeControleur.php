<?php
class CommandeControleur extends Controleur
{
    // Historique des commandes de l'utilisateur connecté
    public function index(): void
    {
        $this->exigerConnexion();
        $this->afficher('commandes/index', [
            'titre' => 'Mes commandes',
            'commandes' => Commande::parUtilisateur($_SESSION['utilisateur']['id']),
        ]);
    }

    // Transforme le panier en commande
    public function valider(): void
    {
        $this->exigerConnexion();
        $this->exigerPost();

        if (Panier::contenu()) {
            try {
                [$id, $total] = Commande::creer($_SESSION['utilisateur']['id'], Panier::contenu());
                Panier::vider();
                message("Merci ! Votre commande n°$id (" . prix($total) . ') a bien été enregistrée.');
            } catch (RuntimeException $erreur) {
                message('Erreur : ' . $erreur->getMessage());
                $this->rediriger('panier');
            }
        }
        $this->rediriger('commandes');
    }
}
