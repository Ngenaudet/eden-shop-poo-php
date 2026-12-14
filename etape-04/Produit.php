<?php

class Produit
{
    // private : on ne peut plus toucher ces propriétés depuis l'extérieur.
    private string $nom;
    private float $prix;

    public function __construct(string $nom, float $prix)
    {
        // Le constructeur passe par les setters : les règles s'appliquent dès la création.
        $this->setNom($nom);
        $this->setPrix($prix);
    }

    // GETTERS : lire une valeur
    public function getNom(): string
    {
        return $this->nom;
    }

    public function getPrix(): float
    {
        return $this->prix;
    }

    // SETTERS : modifier une valeur... en respectant les règles
    public function setNom(string $nom): void
    {
        if (trim($nom) === '') {
            throw new InvalidArgumentException('Le nom ne peut pas être vide.');
        }
        $this->nom = $nom;
    }

    public function setPrix(float $prix): void
    {
        if ($prix <= 0) {
            throw new InvalidArgumentException("Prix refusé pour « {$this->nom} » : $prix € (il doit être positif).");
        }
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
