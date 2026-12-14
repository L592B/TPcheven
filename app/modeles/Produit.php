<?php
class Produit
{
    // Liste des produits, filtrés par catégorie et/ou par mot recherché
    public static function rechercher(int $categorieId = 0, string $recherche = ''): array
    {
        $sql = 'SELECT p.*, c.nom AS categorie FROM produits p LEFT JOIN categories c ON c.id = p.categorie_id WHERE 1';
        $parametres = [];
        if ($categorieId) {
            $sql .= ' AND p.categorie_id = ?';
            $parametres[] = $categorieId;
        }
        if ($recherche !== '') {
            $sql .= ' AND p.nom LIKE ?';
            $parametres[] = '%' . $recherche . '%';
        }
        $requete = Bdd::connexion()->prepare($sql . ' ORDER BY p.nom');
        $requete->execute($parametres);
        return $requete->fetchAll();
    }

    public static function trouver(int $id): ?array
    {
        $requete = Bdd::connexion()->prepare('SELECT p.*, c.nom AS categorie FROM produits p LEFT JOIN categories c ON c.id = p.categorie_id WHERE p.id = ?');
        $requete->execute([$id]);
        return $requete->fetch() ?: null;
    }

    // Produits dont l'id est dans la liste (pour le panier)
    public static function parIds(array $ids): array
    {
        if (!$ids) {
            return [];
        }
        $marqueurs = implode(',', array_fill(0, count($ids), '?'));
        $requete = Bdd::connexion()->prepare("SELECT * FROM produits WHERE id IN ($marqueurs)");
        $requete->execute(array_values($ids));
        return $requete->fetchAll();
    }

    public static function creer(array $produit): void
    {
        Bdd::connexion()->prepare('INSERT INTO produits (nom, description, prix, stock, image, categorie_id) VALUES (?, ?, ?, ?, ?, ?)')
            ->execute([$produit['nom'], $produit['description'], $produit['prix'], $produit['stock'], $produit['image'], $produit['categorie_id']]);
    }

    public static function modifier(int $id, array $produit): void
    {
        Bdd::connexion()->prepare('UPDATE produits SET nom=?, description=?, prix=?, stock=?, image=?, categorie_id=? WHERE id=?')
            ->execute([$produit['nom'], $produit['description'], $produit['prix'], $produit['stock'], $produit['image'], $produit['categorie_id'], $id]);
    }

    public static function supprimer(int $id): void
    {
        Bdd::connexion()->prepare('DELETE FROM produits WHERE id = ?')->execute([$id]);
    }
}
