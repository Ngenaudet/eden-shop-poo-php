<?php

// Un panier CONTIENT des produits : c'est la COMPOSITION (un objet qui utilise d'autres objets).
class Panier
{
    /** @var array<string, array{produit: Produit, quantite: int}> */
    private array $lignes = [];

    // Les lignes sont rangées par nom de produit : un même produit = une seule ligne.
    public function ajouter(Produit $produit, int $quantite = 1): void
    {
        $cle = $produit->getNom();

        if (isset($this->lignes[$cle])) {
            $this->lignes[$cle]['quantite'] += $quantite;
        } else {
            $this->lignes[$cle] = ['produit' => $produit, 'quantite' => $quantite];
        }

        // Bonus : 10 exemplaires maximum par produit
        if ($this->lignes[$cle]['quantite'] > 10) {
            $this->lignes[$cle]['quantite'] = 10;
            throw new InvalidArgumentException("10 exemplaires maximum pour « $cle ».");
        }
    }

    public function retirer(Produit $produit): void
    {
        unset($this->lignes[$produit->getNom()]);
    }

    public function vider(): void
    {
        $this->lignes = [];
    }

    public function estVide(): bool
    {
        return count($this->lignes) === 0;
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
        $html .= '</tbody><tfoot><tr><td colspan="3">Total (' . $this->nombreArticles() . ' articles)</td>'
            . '<td class="n">' . $this->euros($this->total()) . '</td></tr></tfoot></table>';
        return $html;
    }

    private function euros(float $montant): string
    {
        return number_format($montant, 2, ',', ' ') . ' €';
    }
}
