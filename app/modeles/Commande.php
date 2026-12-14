<?php
class Commande
{
    // Enregistre la commande dans une transaction et met à jour le stock. Renvoie [id, total].
    public static function creer(int $utilisateurId, array $panier): array
    {
        $bdd = Bdd::connexion();
        $bdd->beginTransaction();
        try {
            $total = 0;
            $lignes = [];
            $requete = $bdd->prepare('SELECT id, prix, stock FROM produits WHERE id = ? FOR UPDATE');
            foreach ($panier as $id => $quantite) {
                $requete->execute([$id]);
                $produit = $requete->fetch();
                if (!$produit || $produit['stock'] < $quantite) {
                    throw new RuntimeException('Stock insuffisant pour un des produits.');
                }
                $total += $produit['prix'] * $quantite;
                $lignes[] = [$id, $quantite, $produit['prix']];
            }

            $bdd->prepare('INSERT INTO commandes (utilisateur_id, total) VALUES (?, ?)')->execute([$utilisateurId, $total]);
            $commandeId = (int) $bdd->lastInsertId();

            $ajouterLigne = $bdd->prepare('INSERT INTO commande_lignes (commande_id, produit_id, quantite, prix_unitaire) VALUES (?, ?, ?, ?)');
            $retirerStock = $bdd->prepare('UPDATE produits SET stock = stock - ? WHERE id = ?');
            foreach ($lignes as [$id, $quantite, $prixUnitaire]) {
                $ajouterLigne->execute([$commandeId, $id, $quantite, $prixUnitaire]);
                $retirerStock->execute([$quantite, $id]);
            }

            $bdd->commit();
            return [$commandeId, $total];
        } catch (Throwable $erreur) {
            $bdd->rollBack();
            throw $erreur;
        }
    }

    public static function parUtilisateur(int $utilisateurId): array
    {
        $requete = Bdd::connexion()->prepare(
            "SELECT c.*, GROUP_CONCAT(CONCAT(l.quantite, ' × ', p.nom) SEPARATOR ', ') AS articles
             FROM commandes c
             JOIN commande_lignes l ON l.commande_id = c.id
             JOIN produits p ON p.id = l.produit_id
             WHERE c.utilisateur_id = ?
             GROUP BY c.id
             ORDER BY c.cree_le DESC"
        );
        $requete->execute([$utilisateurId]);
        return $requete->fetchAll();
    }

    // Nombre de commandes et chiffre d'affaires (page admin)
    public static function statistiques(): array
    {
        return Bdd::connexion()->query('SELECT COUNT(*) AS nb, COALESCE(SUM(total), 0) AS ca FROM commandes')->fetch();
    }
}
