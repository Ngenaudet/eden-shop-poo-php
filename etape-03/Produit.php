<?php

class Produit
{
    public string $nom;
    public float $prix;

    // Le CONSTRUCTEUR est appelé automatiquement par new.
    // Il oblige à donner un nom et un prix dès la création.
    public function __construct(string $nom, float $prix)
    {
        $this->nom = $nom;
        $this->prix = $prix;
    }

    public function prixFormate(): string
    {
        return number_format($this->prix, 2, ',', ' ') . ' €';
    }

    public function carte(): string
    {
        return '<div class="carte">'
            . '<h3>' . htmlspecialchars($this->nom) . '</h3>'
            . '<p class="prix">' . $this->prixFormate() . '</p>'
            . '</div>';
    }
}
