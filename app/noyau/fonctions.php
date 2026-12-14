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

// Jeton de sécurité (anti-CSRF) : inséré dans chaque formulaire, vérifié à la réception
function champ_jeton(): string
{
    if (empty($_SESSION['jeton'])) {
        $_SESSION['jeton'] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="jeton" value="' . $_SESSION['jeton'] . '">';
}

function verifier_jeton(): void
{
    $jeton = $_POST['jeton'] ?? '';
    if (empty($_SESSION['jeton']) || !hash_equals($_SESSION['jeton'], $jeton)) {
        http_response_code(403);
        die('Requête refusée (jeton invalide).');
    }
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
