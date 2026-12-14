<?php
// Fonctions utilitaires disponibles partout (contrôleurs et vues)

// Protège l'affichage d'un texte dans le HTML (contre les failles XSS)
function echapper($valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

function prix($montant): string
{
    return number_format((float) $montant, 2, ',', ' ') . ' €';
}

// Construit un lien : url('produit', ['id' => 3]) donne index.php?route=produit&id=3
function url(string $route = '', array $parametres = []): string
{
    $parametres = $route === '' ? $parametres : ['route' => $route] + $parametres;
    return 'index.php' . ($parametres ? '?' . http_build_query($parametres) : '');
}

function est_admin(): bool
{
    return !empty($_SESSION['utilisateur']['admin']);
}

// Message affiché une seule fois sur la page suivante.
// message('Texte') l'enregistre ; message() le lit puis l'efface.
function message(?string $texte = null): ?string
{
    if ($texte !== null) {
        $_SESSION['message'] = $texte;
        return null;
    }
    $lu = $_SESSION['message'] ?? null;
    unset($_SESSION['message']);
    return $lu;
}
