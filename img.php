<?php
// Génère une illustration de produit en SVG : un emoji sur un fond coloré.
// Exemple : img.php?e=👕&c=e5f0ec
$emoji = mb_substr($_GET['e'] ?? '🛍️', 0, 4);
$couleur = preg_match('/^[0-9a-f]{6}$/i', $_GET['c'] ?? '') ? $_GET['c'] : 'e5f0ec';

header('Content-Type: image/svg+xml; charset=utf-8');
header('Cache-Control: public, max-age=86400');
?>
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400">
    <defs>
        <radialGradient id="g" cx="50%" cy="40%" r="70%">
            <stop offset="0" stop-color="#ffffff" stop-opacity=".7"/>
            <stop offset="1" stop-color="#ffffff" stop-opacity="0"/>
        </radialGradient>
    </defs>
    <rect width="400" height="400" fill="#<?= $couleur ?>"/>
    <rect width="400" height="400" fill="url(#g)"/>
    <ellipse cx="200" cy="300" rx="95" ry="16" fill="#000" opacity=".08"/>
    <text x="200" y="225" font-size="170" text-anchor="middle" dominant-baseline="middle"><?= htmlspecialchars($emoji, ENT_XML1) ?></text>
</svg>
