<?php

class Produit
{
    public string $nom;
    public float $prix;
    public int $stock;

    public function __construct(string $nom, float $prix, int $stock = 0)
    {
        $this->nom = $nom;
        $this->prix = $prix;
        $this->stock = $stock;
    }

    public function prixFormate(): string
    {
        return number_format($this->prix, 2, ',', ' ') . ' €';
    }

    public function estDisponible(): bool
    {
        return $this->stock > 0;
    }

    public function badgeStock(): string
    {
        if ($this->estDisponible()) {
            return '<span class="badge">En stock (' . $this->stock . ')</span>';
        }
        return '<span class="badge alerte">Rupture</span>';
    }

    // Bonus
    public function vendre(int $quantite): void
    {
        $this->stock -= $quantite;
    }

    public function carte(): string
    {
        return '<div class="carte">'
            . '<h3>' . htmlspecialchars($this->nom) . '</h3>'
            . $this->badgeStock()
            . '<p class="prix">' . $this->prixFormate() . '</p>'
            . '</div>';
    }
}
