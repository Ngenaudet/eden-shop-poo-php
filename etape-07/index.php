<?php
// ÉTAPE 7 — Classe abstraite et interface
require 'Livrable.php';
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
$panier->ajouter($ebook);

$erreur = null;
try {
    $mystere = new Produit('Produit mystère', 10);
} catch (Error $e) {
    $erreur = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Eden Shop · Étape 7</title><link rel="stylesheet" href="../style.css"></head>
<body>
<header><h1>Eden Shop</h1><span>Étape 7 · abstraction et interface · <?= $panier->nombreArticles() ?> articles</span></header>
<main>
    <h2>Nos produits</h2>
    <div class="grille">
        <?php foreach ($produits as $produit): ?>
            <?= $produit->carte() ?>
        <?php endforeach; ?>
    </div>

    <h2>Qui respecte le contrat Livrable ?</h2>
    <table>
        <tr><th>Produit</th><th>Classe</th><th>Livrable ?</th></tr>
        <?php foreach ($produits as $produit): ?>
            <tr>
                <td><?= htmlspecialchars($produit->getNom()) ?></td>
                <td><code><?= get_class($produit) ?></code></td>
                <td><?= $produit instanceof Livrable ? '✅ oui' : '— non' ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h2>Mon panier</h2>
    <?= $panier->tableau() ?>

    <h2>Un « produit tout court » n'existe pas</h2>
    <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
</main>
</body>
</html>
