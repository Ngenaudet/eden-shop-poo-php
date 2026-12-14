<?php

class Produit
{
    // protected : invisible depuis l'extérieur, mais visible par les classes ENFANTS.
    protected string $nom;
    protected float $prix;

    public function __construct(string $nom, float $prix)
    {
        $this->setNom($nom);
        $this->setPrix($prix);
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getPrix(): float
    {
        return $this->prix;
    }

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

    // Par défaut, pas de badge. Les enfants vont REDÉFINIR cette méthode.
    public function badge(): string
    {
        return '';
    }

    public function carte(): string
    {
        return '<div class="carte">'
            . '<h3>' . htmlspecialchars($this->nom) . '</h3>'
            . $this->badge()   // appelle la version de l'enfant si elle existe
            . '<p class="prix">' . $this->prixFormate() . '</p>'
            . '</div>';
    }
}
