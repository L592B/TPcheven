<?php
// Le panier est stocké en session : [id_produit => quantité]
class Panier
{
    public static function contenu(): array
    {
        return $_SESSION['panier'] ?? [];
    }

    public static function nbArticles(): int
    {
        return array_sum(self::contenu());
    }

    public static function quantite(int $id): int
    {
        return self::contenu()[$id] ?? 0;
    }

    // Fixe la quantité d'un produit, sans dépasser le stock
    public static function definir(int $id, int $quantite, int $stock): void
    {
        $quantite = max(1, min($quantite, $stock));
        $_SESSION['panier'][$id] = $quantite;
    }

    public static function retirer(int $id): void
    {
        unset($_SESSION['panier'][$id]);
    }

    public static function vider(): void
    {
        $_SESSION['panier'] = [];
    }

    // Lignes détaillées (produit + quantité + sous-total) et total
    public static function detail(): array
    {
        $contenu = self::contenu();
        $lignes = [];
        $total = 0;
        foreach (Produit::parIds(array_keys($contenu)) as $produit) {
            $produit['quantite'] = $contenu[$produit['id']];
            $produit['sous_total'] = $produit['quantite'] * $produit['prix'];
            $total += $produit['sous_total'];
            $lignes[] = $produit;
        }
        return [$lignes, $total];
    }
}
