<?php
// CORRIGÉ CAS PRATIQUE 3 — un panier plus malin
require 'Produit.php';
require 'Panier.php';

$tshirt = new Produit('T-shirt Eden', 19.9);
$mug = new Produit('Mug Eden', 9.5);
$casquette = new Produit('Casquette Eden', 15);

$panier = new Panier();
$panier->ajouter($tshirt);
$panier->ajouter($mug);
$panier->ajouter($tshirt);      // même produit : la quantité passe à 2
$panier->ajouter($casquette);
$panier->retirer($casquette);   // la casquette disparaît

$erreur = null;
try {
    $panier->ajouter($mug, 15); // bonus : plafond de 10
} catch (InvalidArgumentException $e) {
    $erreur = $e->getMessage();
}

$vide = new Panier();
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Eden Shop · CP3</title><link rel="stylesheet" href="../../style.css"></head>
<body>
<header><h1>Eden Shop</h1><span>Corrigé cas pratique 3 · <?= $panier->nombreArticles() ?> articles</span></header>
<main>
    <h2>Mon panier</h2>
    <?= $panier->tableau() ?>
    <?php if ($erreur): ?><p class="erreur"><?= htmlspecialchars($erreur) ?></p><?php endif; ?>

    <h2>Un autre panier</h2>
    <p><?= $vide->estVide() ? 'Ce panier est vide.' : 'Ce panier contient des articles.' ?></p>
</main>
</body>
</html>
