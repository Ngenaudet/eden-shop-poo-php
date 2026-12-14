<?php

namespace EdenShop\Catalogue;

// Un ProduitPhysique EST UN Produit (extends) et RESPECTE le contrat Livrable (implements).
class ProduitPhysique extends Produit implements Livrable
{
    // Une CONSTANTE de classe : une valeur fixe, connue de tous, écrite en MAJUSCULES.
    public const TARIF_KG = 2.5;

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
        return $this->poids * self::TARIF_KG;
    }

    public function badge(): string
    {
        return '<span class="badge">📦 ' . str_replace('.', ',', (string) $this->poids) . ' kg</span>';
    }
}
