<?php
// Classe mère de tous les contrôleurs
abstract class Controleur
{
    // Affiche une vue entourée de l'en-tête et du pied de page.
    // Les vues lisent leurs données dans le tableau $donnees : $donnees['produits'], etc.
    protected function afficher(string $vue, array $donnees = []): void
    {
        require __DIR__ . '/../vues/gabarit/entete.php';
        require __DIR__ . '/../vues/' . $vue . '.php';
        require __DIR__ . '/../vues/gabarit/pied.php';
    }

    protected function rediriger(string $route, array $parametres = []): void
    {
        header('Location: ' . url($route, $parametres));
        exit;
    }

    protected function estPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    // Pour les actions qui modifient des données : formulaire POST + jeton valides
    protected function exigerPost(): void
    {
        if (!$this->estPost()) {
            $this->rediriger('');
        }
        verifier_jeton();
    }

    protected function exigerConnexion(): void
    {
        if (!isset($_SESSION['utilisateur'])) {
            message('Connectez-vous pour accéder à cette page.');
            $this->rediriger('connexion');
        }
    }

    protected function exigerAdmin(): void
    {
        if (!est_admin()) {
            http_response_code(403);
            $this->afficher('erreur', ['titre' => 'Accès refusé', 'texte' => 'Accès réservé aux administrateurs.']);
            exit;
        }
    }
}
