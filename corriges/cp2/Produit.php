<?php

class Produit
{
    // private : on ne peut plus toucher ces propriétés depuis l'extérieur.
    private string $nom;
    private float $prix;
    private int $stock = 0;

    public function __construct(string $nom, float $prix, int $stock = 0)
    {
        $this->setNom($nom);
        $this->setPrix($prix);
        $this->ajouterStock($stock);
    }

    public function getStock(): int
    {
        return $this->stock;
    }

    // Pas de setStock() : on ne « fixe » pas un stock, on en ajoute ou on en retire.
    public function ajouterStock(int $quantite): void
    {
        if ($quantite < 0) {
            throw new InvalidArgumentException('On ne peut pas ajouter une quantité négative.');
        }
        $this->stock += $quantite;
    }

    public function retirerStock(int $quantite): void
    {
        if ($quantite <= 0) {
            throw new InvalidArgumentException('La quantité doit être supérieure à 0.');
        }
        if ($quantite > $this->stock) {
            throw new InvalidArgumentException("Stock insuffisant pour « {$this->nom} » : $quantite demandés, {$this->stock} disponibles.");
        }
        $this->stock -= $quantite;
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
        // Bonus : au moins 3 caractères
        if (mb_strlen(trim($nom)) < 3) {
            throw new InvalidArgumentException("Nom refusé : « $nom » (3 caractères minimum).");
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
            . '<span class="badge' . ($this->stock > 0 ? '' : ' alerte') . '">Stock : ' . $this->stock . '</span>'
            . '<p class="prix">' . $this->prixFormate() . '</p>'
            . '</div>';
    }
}
