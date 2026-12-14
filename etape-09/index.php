<?php
// ÉTAPE 9 — Namespaces, autoload et données en JSON
require 'autoload.php';

use EdenShop\Catalogue\Catalogue;
use EdenShop\Panier\Panier;

$catalogue = Catalogue::depuisJson(__DIR__ . '/produits.json');

$panier = new Panier();
$panier->ajouter($catalogue->trouver('EDEN-001'), 2);
$panier->ajouter($catalogue->trouver('EDEN-006'));
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Eden Shop · Étape 9</title><link rel="stylesheet" href="../style.css"></head>
<body>
<header><h1>Eden Shop</h1><span>Étape 9 · namespaces et autoload · <?= count($catalogue->tous()) ?> produits chargés depuis produits.json</span></header>
<main>
    <h2>Nos produits</h2>
    <div class="grille">
        <?php foreach ($catalogue->tous() as $produit): ?>
            <?= $produit->carte() ?>
        <?php endforeach; ?>
    </div>

    <h2>Mon panier</h2>
    <?= $panier->tableau() ?>

    <h2>Fichiers chargés automatiquement</h2>
    <pre><?php foreach (get_included_files() as $fichier) echo basename(dirname($fichier)) . '/' . basename($fichier) . "\n"; ?></pre>
</main>
</body>
</html>
