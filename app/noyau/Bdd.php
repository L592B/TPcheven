<?php
// Connexion à la base de données, créée une seule fois puis réutilisée
class Bdd
{
    private static ?PDO $connexion = null;

    public static function connexion(): PDO
    {
        if (self::$connexion === null) {
            self::$connexion = new PDO(
                'mysql:host=' . BDD_HOTE . ';dbname=' . BDD_NOM . ';charset=utf8mb4',
                BDD_UTILISATEUR,
                BDD_MOT_DE_PASSE,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        }
        return self::$connexion;
    }
}
