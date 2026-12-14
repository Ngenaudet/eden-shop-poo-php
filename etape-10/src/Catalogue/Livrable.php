<?php

namespace EdenShop\Catalogue;

// Une INTERFACE est un contrat : « si tu es Livrable, tu DOIS avoir ces méthodes ».
// Elle ne contient aucun code, seulement des signatures.
interface Livrable
{
    public function getPoids(): float;

    public function fraisPort(): float;
}
