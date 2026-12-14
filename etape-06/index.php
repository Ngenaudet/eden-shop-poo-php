<?php
// ÉTAPE 6 — L'héritage : produits physiques et produits numériques
require 'Produit.php';
require 'ProduitPhysique.php';
require 'ProduitNumerique.php';
require 'Panier.php';

$tshirt = new ProduitPhysique('T-shirt Eden', 19.9, 0.2);
$mug = new ProduitPhysique('Mug Eden', 9.5, 0.4);
$ebook = new ProduitNumerique('E-book « PHP facile »', 12, 'PDF');
$formation = new ProduitNumerique('Formation POO en 2 h', 49, 'MP4');

$produits = [$tshirt, $mug, $ebook, $formation];

$panier = new Panier();
$panier->ajouter($tshirt, 2);
$panier->ajouter($mug);
$panier->ajouter($ebook); // Panier::ajouter(Produit) accepte aussi les enfants de Produit
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Eden Shop · Étape 6</title><link rel="stylesheet" href="../style.css"></head>
<body>
<header><h1>Eden Shop</h1><span>Étape 6 · l'héritage · <?= $panier->nombreArticles() ?> articles</span></header>
<main>
    <h2>Nos produits</h2>
    <div class="grille">
        <?php foreach ($produits as $produit): ?>
            <?= $produit->carte() ?>
        <?php endforeach; ?>
    </div>

    <h2>Mon panier</h2>
    <?= $panier->tableau() ?>
</main>
</body>
</html>
