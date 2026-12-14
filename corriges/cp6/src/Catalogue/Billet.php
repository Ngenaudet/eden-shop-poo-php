<?php

namespace EdenShop\Catalogue;

// Un billet EST UN Produit. Bonus : il est envoyé par courrier, donc il respecte Livrable.
class Billet extends Produit implements Livrable
{
    private \DateTimeImmutable $date;
    private string $lieu;

    public function __construct(string $nom, float $prix, string $date, string $lieu)
    {
        parent::__construct($nom, $prix);
        $this->date = new \DateTimeImmutable($date);
        $this->lieu = $lieu;
    }

    // Obligatoire : Produit::badge() est abstraite
    public function badge(): string
    {
        return '<span class="badge alerte">🎟 ' . $this->date->format('d/m/Y') . ' · ' . htmlspecialchars($this->lieu) . '</span>';
    }

    // Bonus : les deux méthodes exigées par le contrat Livrable
    public function getPoids(): float
    {
        return 0.01;
    }

    public function fraisPort(): float
    {
        return 3; // envoi en lettre suivie, prix fixe
    }
}
