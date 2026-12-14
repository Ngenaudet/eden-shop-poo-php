<?php
// ÉTAPE 3 — Le constructeur
require 'Produit.php';

// Une ligne par produit, impossible d'oublier le prix.
$produits = [
    new Produit('T-shirt Eden', 19.9),
    new Produit('Mug Eden', 9.5),
    new Produit('Casquette Eden', 15),
    new Produit('Sweat Eden', 39),
    new Produit('Tote bag Eden', 12.5),
];

// Essayez : new Produit('Stylo');  → ArgumentCountError (il manque le prix)
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Eden Shop · Étape 3</title><link rel="stylesheet" href="../style.css"></head>
<body>
<header><h1>Eden Shop</h1><span>Étape 3 · le constructeur</span></header>
<main>
    <h2>Nos produits (<?= count($produits) ?>)</h2>
    <div class="grille">
        <?php foreach ($produits as $produit): ?>
            <?= $produit->carte() ?>
        <?php endforeach; ?>
    </div>
</main>
</body>
</html>
