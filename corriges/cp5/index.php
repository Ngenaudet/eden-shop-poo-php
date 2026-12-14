<?php
// CORRIGÉ CAS PRATIQUE 5 — une classe outil Prix
require 'Prix.php';
require 'Livrable.php';
require 'Produit.php';
require 'ProduitPhysique.php';
require 'ProduitNumerique.php';
require 'Panier.php';

$tshirt = new ProduitPhysique('T-shirt Eden', 19.9, 0.2);
$mug = new ProduitPhysique('Mug Eden', 9.5, 0.4);
$sweat = new ProduitPhysique('Sweat Eden', 39, 0.6);
$ebook = new ProduitNumerique('E-book « PHP facile »', 12, 'PDF');
$formation = new ProduitNumerique('Formation POO en 2 h', 49, 'MP4');

$produits = [$tshirt, $mug, $sweat, $ebook, $formation];

$panier = new Panier();
$panier->ajouter($tshirt);
$panier->ajouter($mug);
$panier->ajouter($ebook);

$reste = $panier->resteAvantLivraisonOfferte();
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Eden Shop · Étape 8</title><link rel="stylesheet" href="../../style.css"></head>
<body>
<header><h1>Eden Shop</h1><span>Corrigé cas pratique 5 · <?= Produit::nombreCrees() ?> produits au catalogue</span></header>
<main>
    <p class="ok">🚚 Livraison offerte dès <?= Prix::formater(Panier::LIVRAISON_OFFERTE_DES) ?> · sinon <?= Prix::formater(ProduitPhysique::TARIF_KG) ?> par kg</p>

    <h2>Nos produits</h2>
    <div class="grille">
        <?php foreach ($produits as $produit): ?>
            <?= $produit->carte() ?>
        <?php endforeach; ?>
    </div>

    <h2>Mon panier</h2>
    <?= $panier->tableau() ?>
    <?php if ($reste > 0): ?>
        <p class="erreur">Plus que <?= Prix::formater($reste) ?> pour la livraison offerte !</p>
    <?php endif; ?>
</main>
</body>
</html>
