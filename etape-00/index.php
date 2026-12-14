<?php
// ÉTAPE 0 — Le point de départ : des produits rangés dans des tableaux
// Ça marche... mais rien ne protège nos données.

$produits = [
    ['nom' => 'T-shirt Eden', 'prix' => 19.9],
    ['nom' => 'Mug Eden', 'prix' => 9.5],
    ['nom' => 'Casquette Eden', 'prx' => 15],   // faute de frappe : "prx" au lieu de "prix"
];

$produits[1]['prix'] = -50; // un prix négatif ? PHP ne dit rien.
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Eden Shop · Étape 0</title><link rel="stylesheet" href="../style.css"></head>
<body>
<header><h1>Eden Shop</h1><span>Étape 0 · des tableaux</span></header>
<main>
    <h2>Nos produits</h2>
    <div class="grille">
        <?php foreach ($produits as $produit): ?>
            <div class="carte">
                <h3><?= $produit['nom'] ?></h3>
                <p class="prix"><?= $produit['prix'] ?> €</p>
            </div>
        <?php endforeach; ?>
    </div>
</main>
</body>
</html>
