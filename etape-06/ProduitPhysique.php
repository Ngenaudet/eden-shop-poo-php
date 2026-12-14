<?php

// extends : un ProduitPhysique EST UN Produit. Il hérite de tout, et ajoute le poids.
class ProduitPhysique extends Produit
{
    private float $poids; // en kg

    public function __construct(string $nom, float $prix, float $poids)
    {
        parent::__construct($nom, $prix); // on laisse le parent faire son travail
        $this->poids = $poids;
    }

    public function getPoids(): float
    {
        return $this->poids;
    }

    public function fraisPort(): float
    {
        return $this->poids * 2.5; // 2,50 € par kg
    }

    // REDÉFINITION (override) de la méthode du parent
    public function badge(): string
    {
        return '<span class="badge">📦 ' . str_replace('.', ',', (string) $this->poids) . ' kg</span>';
    }
}
