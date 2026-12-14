<?php

namespace EdenShop\Catalogue;

class ProduitNumerique extends Produit
{
    private string $format; // PDF, MP4...

    public function __construct(string $nom, float $prix, string $format)
    {
        parent::__construct($nom, $prix);
        $this->format = $format;
    }

    public function badge(): string
    {
        return '<span class="badge info">⬇ Téléchargement ' . htmlspecialchars($this->format) . '</span>';
    }
}
