<?php
// CORRIGÉ CAS PRATIQUE 6 — code promo (+ bonus : billets dans le JSON)
require 'autoload.php';

use EdenShop\Catalogue\Catalogue;
use EdenShop\Panier\CodePromo;
use EdenShop\Panier\Panier;

session_start();
$_SESSION['panier'] ??= []; // la session garde [référence => quantité] entre deux pages

$catalogue = Catalogue::depuisJson(__DIR__ . '/produits.json');

// 1. Le visiteur a cliqué sur un bouton : on met à jour la session puis on recharge la page
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reference = $_POST['reference'] ?? '';

    if ($_POST['action'] === 'ajouter' && $catalogue->trouver($reference)) {
        $_SESSION['panier'][$reference] = ($_SESSION['panier'][$reference] ?? 0) + 1;
    }
    if ($_POST['action'] === 'vider') {
        $_SESSION['panier'] = [];
        unset($_SESSION['code']);
    }
    if ($_POST['action'] === 'code') {
        $code = CodePromo::trouver($_POST['code'] ?? '');
        if ($code) {
            $_SESSION['code'] = $code->getCode();
        } else {
            $_SESSION['flash'] = 'Code promo inconnu.';
        }
    }

    header('Location: ./');
    exit;
}

// 2. On reconstruit l'objet Panier à partir de la session
$panier = new Panier();
foreach ($_SESSION['panier'] as $reference => $quantite) {
    $panier->ajouter($catalogue->trouver($reference), $quantite);
}
if (isset($_SESSION['code'])) {
    $panier->appliquerCode(CodePromo::trouver($_SESSION['code']));
}
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

function boutonAjouter(string $reference): string
{
    return '<form method="post"><input type="hidden" name="action" value="ajouter">'
        . '<input type="hidden" name="reference" value="' . $reference . '">'
        . '<button>Ajouter au panier</button></form>';
}

$reste = $panier->resteAvantLivraisonOfferte();
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Eden Shop</title><link rel="stylesheet" href="../../style.css"></head>
<body>
<header><h1>Eden Shop</h1><span>🛒 <?= $panier->nombreArticles() ?> article(s)</span></header>
<main>
    <p class="ok">🚚 Livraison offerte dès <?= Panier::LIVRAISON_OFFERTE_DES ?> €</p>

    <h2>Nos produits</h2>
    <div class="grille">
        <?php foreach ($catalogue->tous() as $produit): ?>
            <?= $produit->carte(boutonAjouter($produit->getReference())) ?>
        <?php endforeach; ?>
    </div>

    <h2>Mon panier</h2>
    <?php if ($panier->nombreArticles() === 0): ?>
        <p>Votre panier est vide.</p>
    <?php else: ?>
        <?= $panier->tableau() ?>
        <?php if ($reste > 0): ?>
            <p class="erreur">Plus que <?= number_format($reste, 2, ',', ' ') ?> € pour la livraison offerte !</p>
        <?php endif; ?>
        <?php if ($flash): ?><p class="erreur"><?= htmlspecialchars($flash) ?></p><?php endif; ?>
        <form method="post" style="margin:12px 0">
            <input type="hidden" name="action" value="code">
            <input name="code" placeholder="Code promo"> <button>Appliquer</button>
        </form>
        <form method="post"><input type="hidden" name="action" value="vider"><button class="secondaire">Vider le panier</button></form>
    <?php endif; ?>
</main>
</body>
</html>
