<?php

namespace EdenShop\Panier;

class CodePromo
{
    // Les codes valides : code => pourcentage de remise
    public const CODES = [
        'EDEN10' => 10,
        'MASTER20' => 20,
    ];

    private string $code;
    private int $pourcentage;

    public function __construct(string $code, int $pourcentage)
    {
        if ($pourcentage < 1 || $pourcentage > 90) {
            throw new \InvalidArgumentException('La remise doit être comprise entre 1 et 90 %.');
        }
        $this->code = strtoupper($code);
        $this->pourcentage = $pourcentage;
    }

    // Fabrique statique : renvoie un CodePromo si le code existe, sinon null
    public static function trouver(string $code): ?self
    {
        $code = strtoupper(trim($code));
        return isset(self::CODES[$code]) ? new self($code, self::CODES[$code]) : null;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getPourcentage(): int
    {
        return $this->pourcentage;
    }

    public function remise(float $montant): float
    {
        return round($montant * $this->pourcentage / 100, 2);
    }
}
