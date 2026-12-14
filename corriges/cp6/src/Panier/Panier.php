<?php

namespace EdenShop\Panier;

// use : on indique où trouver les classes d'un autre namespace.
use EdenShop\Catalogue\Livrable;
use EdenShop\Catalogue\Produit;

// Un panier CONTIENT des produits : c'est la COMPOSITION (un objet qui utilise d'autres objets).
class Panier
{
    public const LIVRAISON_OFFERTE_DES = 50;

    /** @var array<int, array{produit: Produit, quantite: int}> */
    private array $lignes = [];

    private ?CodePromo $codePromo = null; // ? : peut valoir null (pas de code)

    public function appliquerCode(CodePromo $code): void
    {
        $this->codePromo = $code;
    }

    public function remise(): float
    {
        return $this->codePromo ? $this->codePromo->remise($this->total()) : 0;
    }

    public function totalAPayer(): float
    {
        return $this->total() - $this->remise() + $this->fraisPort();
    }

    // Le type « Produit » devant $produit : seul un objet Produit est accepté.
    public function ajouter(Produit $produit, int $quantite = 1): void
    {
        $this->lignes[] = ['produit' => $produit, 'quantite' => $quantite];
    }

    public function nombreArticles(): int
    {
        $nombre = 0;
        foreach ($this->lignes as $ligne) {
            $nombre += $ligne['quantite'];
        }
        return $nombre;
    }

    public function total(): float
    {
        $total = 0;
        foreach ($this->lignes as $ligne) {
            // Le panier demande son prix au produit : il ne fouille pas dans ses données.
            $total += $ligne['produit']->getPrix() * $ligne['quantite'];
        }
        return $total;
    }

    // Le panier ne connaît plus « ProduitPhysique » : il demande juste « es-tu Livrable ? »
    public function fraisPort(): float
    {
        if ($this->total() >= self::LIVRAISON_OFFERTE_DES) {
            return 0;
        }
        $frais = 0;
        foreach ($this->lignes as $ligne) {
            if ($ligne['produit'] instanceof Livrable) {
                $frais += $ligne['produit']->fraisPort() * $ligne['quantite'];
            }
        }
        return $frais;
    }

    public function resteAvantLivraisonOfferte(): float
    {
        return max(0, self::LIVRAISON_OFFERTE_DES - $this->total());
    }

    public function tableau(): string
    {
        $html = '<table><thead><tr><th>Produit</th><th class="n">Prix</th><th class="n">Qté</th><th class="n">Sous-total</th></tr></thead><tbody>';
        foreach ($this->lignes as $ligne) {
            $produit = $ligne['produit'];
            $html .= '<tr><td>' . htmlspecialchars($produit->getNom()) . '</td>'
                . '<td class="n">' . $produit->prixFormate() . '</td>'
                . '<td class="n">' . $ligne['quantite'] . '</td>'
                . '<td class="n">' . $this->euros($produit->getPrix() * $ligne['quantite']) . '</td></tr>';
        }
        $html .= '</tbody><tfoot>'
            . '<tr><td colspan="3">Articles (' . $this->nombreArticles() . ')</td><td class="n">' . $this->euros($this->total()) . '</td></tr>'
            . '<tr><td colspan="3">Frais de port</td><td class="n">' . $this->euros($this->fraisPort()) . '</td></tr>'
            . ($this->codePromo
                ? '<tr><td colspan="3">Code ' . $this->codePromo->getCode() . ' (−' . $this->codePromo->getPourcentage() . ' %)</td><td class="n">−' . $this->euros($this->remise()) . '</td></tr>'
                : '')
            . '<tr><td colspan="3">À payer</td><td class="n">' . $this->euros($this->totalAPayer()) . '</td></tr>'
            . '</tfoot></table>';
        return $html;
    }

    private function euros(float $montant): string
    {
        return number_format($montant, 2, ',', ' ') . ' €';
    }
}
