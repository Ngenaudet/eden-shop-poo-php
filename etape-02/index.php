<?php
// ÉTAPE 2 — Les méthodes et $this
require 'Produit.php';

$tshirt = new Produit();
$tshirt->nom = 'T-shirt Eden';
$tshirt->prix = 19.9;

$mug = new Produit();
$mug->nom = 'Mug Eden';
$mug->prix = 9.5;

$casquette = new Produit();
$casquette->nom = 'Casquette Eden';
$casquette->prix = 15;

$produits = [$tshirt, $mug, $casquette];
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Eden Shop · Étape 2</title><link rel="stylesheet" href="../style.css"></head>
<body>
<header><h1>Eden Shop</h1><span>Étape 2 · les méthodes</span></header>
<main>
    <h2>Nos produits</h2>
    <div class="grille">
        <?php foreach ($produits as $produit): ?>
            <?= $produit->carte() ?>
        <?php endforeach; ?>
    </div>

    <p>Le mug coûte <?= $mug->prixFormate() ?>.</p>
</main>
</body>
</html>
