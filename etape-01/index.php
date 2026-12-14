<?php
// ÉTAPE 1 — Classe et objets
require 'Produit.php';

// Un OBJET est un exemplaire fabriqué avec le moule : new Produit()
$tshirt = new Produit();
$tshirt->nom = 'T-shirt Eden';   // -> sert à accéder à une propriété
$tshirt->prix = 19.9;

$mug = new Produit();
$mug->nom = 'Mug Eden';
$mug->prix = 9.5;

$casquette = new Produit();
$casquette->nom = 'Casquette Eden';
$casquette->prx = 15;            // faute de frappe : PHP nous prévient (Deprecated)
$casquette->prix = 15;

$produits = [$tshirt, $mug, $casquette];
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Eden Shop · Étape 1</title><link rel="stylesheet" href="../style.css"></head>
<body>
<header><h1>Eden Shop</h1><span>Étape 1 · classe et objets</span></header>
<main>
    <h2>Nos produits</h2>
    <div class="grille">
        <?php foreach ($produits as $produit): ?>
            <div class="carte">
                <h3><?= $produit->nom ?></h3>
                <p class="prix"><?= $produit->prix ?> €</p>
            </div>
        <?php endforeach; ?>
    </div>

    <h2>À quoi ressemble un objet ?</h2>
    <pre><?php var_dump($tshirt); ?></pre>
</main>
</body>
</html>
