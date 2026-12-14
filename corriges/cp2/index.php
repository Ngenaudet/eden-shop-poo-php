<?php
// CORRIGÉ CAS PRATIQUE 2 — un stock protégé
require 'Produit.php';

$mug = new Produit('Mug Eden', 9.5, 10);
$produits = [new Produit('T-shirt Eden', 19.9, 5), $mug];

$messages = [];
$essais = [
    fn () => $mug->retirerStock(3),
    fn () => $mug->retirerStock(50),
    fn () => $mug->retirerStock(-2),
    fn () => new Produit('Mu', 5),            // bonus
];
foreach ($essais as $essai) {
    try {
        $essai();
        $messages[] = ['ok', 'Opération réussie. Stock du mug : ' . $mug->getStock()];
    } catch (InvalidArgumentException $e) {
        $messages[] = ['erreur', $e->getMessage()];
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Eden Shop · CP2</title><link rel="stylesheet" href="../../style.css"></head>
<body>
<header><h1>Eden Shop</h1><span>Corrigé cas pratique 2</span></header>
<main>
    <div class="grille">
        <?php foreach ($produits as $produit): ?>
            <?= $produit->carte() ?>
        <?php endforeach; ?>
    </div>
    <h2>Tests</h2>
    <?php foreach ($messages as [$type, $texte]): ?>
        <p class="<?= $type ?>"><?= htmlspecialchars($texte) ?></p>
    <?php endforeach; ?>
</main>
</body>
</html>
