<?php

class Produit
{
    public string $nom;
    public float $prix;

    // Une MÉTHODE est une fonction rangée dans la classe.
    // $this = « l'objet sur lequel on appelle la méthode ».
    public function prixFormate(): string
    {
        return number_format($this->prix, 2, ',', ' ') . ' €';
    }

    // L'objet sait s'afficher tout seul.
    public function carte(): string
    {
        return '<div class="carte">'
            . '<h3>' . htmlspecialchars($this->nom) . '</h3>'
            . '<p class="prix">' . $this->prixFormate() . '</p>'
            . '</div>';
    }
}
