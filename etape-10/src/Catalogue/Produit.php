<?php

namespace EdenShop\Catalogue;

// abstract : on ne peut plus faire new Produit(). Un produit est forcément physique ou numérique.
abstract class Produit
{
    // protected : invisible depuis l'extérieur, mais visible par les classes ENFANTS.
    // static : la propriété appartient à la CLASSE, partagée par tous les produits.
    private static int $compteur = 0;

    protected string $reference;
    protected string $nom;
    protected float $prix;

    public function __construct(string $nom, float $prix)
    {
        $this->setNom($nom);
        $this->setPrix($prix);

        self::$compteur++; // self:: = « la classe elle-même »
        $this->reference = sprintf('EDEN-%03d', self::$compteur);
    }

    // Méthode statique : on l'appelle sur la classe, sans objet → Produit::nombreCrees()
    public static function nombreCrees(): int
    {
        return self::$compteur;
    }

    public function getReference(): string
    {
        return $this->reference;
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
            throw new \InvalidArgumentException('Le nom ne peut pas être vide.');
        }
        $this->nom = $nom;
    }

    public function setPrix(float $prix): void
    {
        if ($prix <= 0) {
            throw new \InvalidArgumentException("Prix refusé pour « {$this->nom} » : $prix € (il doit être positif).");
        }
        $this->prix = $prix;
    }

    public function prixFormate(): string
    {
        return number_format($this->prix, 2, ',', ' ') . ' €';
    }

    // Méthode ABSTRAITE : pas de code ici, chaque enfant est OBLIGÉ de l'écrire.
    abstract public function badge(): string;

    // $actions : du HTML en plus (ex. un bouton), vide par défaut
    public function carte(string $actions = ''): string
    {
        return '<div class="carte">'
            . '<span class="ref">' . $this->reference . '</span>'
            . '<h3>' . htmlspecialchars($this->nom) . '</h3>'
            . $this->badge()
            . '<p class="prix">' . $this->prixFormate() . '</p>'
            . $actions
            . '</div>';
    }
}
