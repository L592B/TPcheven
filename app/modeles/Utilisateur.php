<?php
class Utilisateur
{
    public static function parEmail(string $email): ?array
    {
        $requete = Bdd::connexion()->prepare('SELECT * FROM utilisateurs WHERE email = ?');
        $requete->execute([$email]);
        return $requete->fetch() ?: null;
    }

    // Crée un compte et renvoie son id ; le mot de passe est haché
    public static function creer(string $nom, string $email, string $motDePasse): int
    {
        Bdd::connexion()->prepare('INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES (?, ?, ?)')
            ->execute([$nom, $email, password_hash($motDePasse, PASSWORD_DEFAULT)]);
        return (int) Bdd::connexion()->lastInsertId();
    }
}
