<?php

namespace EdenShop\Catalogue;

// Le catalogue charge les produits depuis un fichier JSON et les transforme en objets.
class Catalogue
{
    /** @var array<string, Produit> rangés par référence */
    private array $produits = [];

    public function ajouter(Produit $produit): void
    {
        $this->produits[$produit->getReference()] = $produit;
    }

    /** @return Produit[] */
    public function tous(): array
    {
        return $this->produits;
    }

    public function trouver(string $reference): ?Produit
    {
        return $this->produits[$reference] ?? null;
    }

    // Méthode statique « fabrique » : elle construit un Catalogue tout prêt.
    public static function depuisJson(string $chemin): self
    {
        $donnees = json_decode(file_get_contents($chemin), true);
        $catalogue = new self();

        foreach ($donnees as $ligne) {
            $produit = match ($ligne['type']) {
                'physique' => new ProduitPhysique($ligne['nom'], $ligne['prix'], $ligne['poids']),
                'numerique' => new ProduitNumerique($ligne['nom'], $ligne['prix'], $ligne['format']),
                'billet' => new Billet($ligne['nom'], $ligne['prix'], $ligne['date'], $ligne['lieu']),
            };
            $catalogue->ajouter($produit);
        }

        return $catalogue;
    }
}
