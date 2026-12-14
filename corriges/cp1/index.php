<?php
// CORRIGÉ CAS PRATIQUE 1 — stock et disponibilité
require 'Produit.php';

$mug = new Produit('Mug Eden', 9.5, 3);
$produits = [
    new Produit('T-shirt Eden', 19.9, 12),
    $mug,
    new Produit('Casquette Eden', 15),   // stock par défaut : 0
];

$mug->vendre(3); // bonus : le mug passe en rupture
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Eden Shop · CP1</title><link rel="stylesheet" href="../../style.css"></head>
<body>
<header><h1>Eden Shop</h1><span>Corrigé cas pratique 1</span></header>
<main>
    <h2>Nos produits</h2>
    <div class="grille">
        <?php foreach ($produits as $produit): ?>
            <?= $produit->carte() ?>
        <?php endforeach; ?>
    </div>
</main>
</body>
</html>
