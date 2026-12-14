<?php
// Connexion, inscription et déconnexion
class CompteControleur extends Controleur
{
    public function connexion(): void
    {
        $erreur = '';
        if ($this->estPost()) {
            verifier_jeton();
            $utilisateur = Utilisateur::parEmail(trim($_POST['email'] ?? ''));

            if ($utilisateur && password_verify($_POST['mot_de_passe'] ?? '', $utilisateur['mot_de_passe'])) {
                $this->connecter($utilisateur['id'], $utilisateur['nom'], (bool) $utilisateur['est_admin']);
                message('Bon retour, ' . $utilisateur['nom'] . ' !');
                $this->rediriger('');
            }
            $erreur = 'Email ou mot de passe incorrect.';
        }
        $this->afficher('compte/connexion', ['titre' => 'Connexion', 'erreur' => $erreur]);
    }

    public function inscription(): void
    {
        $erreur = '';
        if ($this->estPost()) {
            verifier_jeton();
            $nom = trim($_POST['nom'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $motDePasse = $_POST['mot_de_passe'] ?? '';

            if ($nom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erreur = 'Nom ou email invalide.';
            } elseif (strlen($motDePasse) < 6) {
                $erreur = 'Le mot de passe doit faire au moins 6 caractères.';
            } elseif (Utilisateur::parEmail($email)) {
                $erreur = 'Cet email est déjà utilisé.';
            } else {
                $this->connecter(Utilisateur::creer($nom, $email, $motDePasse), $nom, false);
                message('Bienvenue, ' . $nom . ' ! Votre compte est créé.');
                $this->rediriger('');
            }
        }
        $this->afficher('compte/inscription', ['titre' => 'Inscription', 'erreur' => $erreur]);
    }

    public function deconnexion(): void
    {
        $_SESSION = [];
        session_destroy();
        $this->rediriger('');
    }

    // Mémorise l'utilisateur dans la session
    private function connecter(int $id, string $nom, bool $admin): void
    {
        session_regenerate_id(true);
        $_SESSION['utilisateur'] = ['id' => $id, 'nom' => $nom, 'admin' => $admin];
    }
}
