<?php
// ÉTAPE 4 — L'encapsulation : private, getters, setters
require 'Produit.php';

$mug = new Produit('Mug Eden', 9.5);
$produits = [
    new Produit('T-shirt Eden', 19.9),
    $mug,
    new Produit('Casquette Eden', 15),
];

// On teste les règles. try / catch attrape l'erreur au lieu de planter la page.
$messages = [];

try {
    $mug->setPrix(-50);
} catch (InvalidArgumentException $e) {
    $messages[] = ['erreur', $e->getMessage()];
}

try {
    $mug->prix = -50; // interdit : la propriété est private
} catch (Error $e) {
    $messages[] = ['erreur', $e->getMessage()];
}

$mug->setPrix(12);
$messages[] = ['ok', 'Nouveau prix du mug : ' . $mug->prixFormate()];
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Eden Shop · Étape 4</title><link rel="stylesheet" href="../style.css"></head>
<body>
<header><h1>Eden Shop</h1><span>Étape 4 · l'encapsulation</span></header>
<main>
    <h2>Nos produits</h2>
    <div class="grille">
        <?php foreach ($produits as $produit): ?>
            <?= $produit->carte() ?>
        <?php endforeach; ?>
    </div>

    <h2>Le produit se défend</h2>
    <?php foreach ($messages as [$type, $texte]): ?>
        <p class="<?= $type ?>"><?= htmlspecialchars($texte) ?></p>
    <?php endforeach; ?>
</main>
</body>
</html>
