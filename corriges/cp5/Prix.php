<?php

// Une classe « outil » : que des membres statiques, on ne fait jamais new Prix().
class Prix
{
    public const DEVISE = '€';

    public static function formater(float $montant): string
    {
        return number_format($montant, 2, ',', ' ') . ' ' . self::DEVISE;
    }
}
