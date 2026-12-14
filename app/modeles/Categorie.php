<?php
class Categorie
{
    public static function toutes(): array
    {
        return Bdd::connexion()->query('SELECT * FROM categories ORDER BY nom')->fetchAll();
    }
}
