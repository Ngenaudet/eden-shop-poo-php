<?php

// AUTOLOAD : plus besoin d'un require par classe.
// Quand PHP rencontre une classe inconnue, il appelle cette fonction avec son nom complet.
// EdenShop\Catalogue\Produit  →  src/Catalogue/Produit.php
spl_autoload_register(function (string $classe) {
    $prefixe = 'EdenShop\\';
    if (!str_starts_with($classe, $prefixe)) {
        return;
    }
    $chemin = __DIR__ . '/src/' . str_replace('\\', '/', substr($classe, strlen($prefixe))) . '.php';
    if (file_exists($chemin)) {
        require $chemin;
    }
});

// Avec Composer, c'est la même chose en une ligne : require 'vendor/autoload.php';
// (voir composer.json, section "autoload")
