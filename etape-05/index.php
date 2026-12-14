<?php
// ÉTAPE 5 — Des objets qui travaillent ensemble : le panier
require 'Produit.php';
require 'Panier.php';

$tshirt = new Produit('T-shirt Eden', 19.9);
$mug = new Produit('Mug Eden', 9.5);
$casquette = new Produit('Casquette Eden', 15);

$panier = new Panier();
$panier->ajouter($tshirt, 2);
$panier->ajouter($mug);
$panier->ajouter($casquette);

$erreur = null;
try {
    $panier->ajouter('Mug Eden'); // une chaîne au lieu d'un objet Produit
} catch (TypeError $e) {
    $erreur = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Eden Shop · Étape 5</title><link rel="stylesheet" href="../style.css"></head>
<body>
<header><h1>Eden Shop</h1><span>Étape 5 · le panier · <?= $panier->nombreArticles() ?> articles</span></header>
<main>
    <h2>Mon panier</h2>
    <?= $panier->tableau() ?>

    <h2>Le panier n'accepte que des produits</h2>
    <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
</main>
</body>
</html>
