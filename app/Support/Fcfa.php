<?php

namespace App\Support;

/**
 * Formate un montant en francs CFA pour l'affichage.
 *
 * Exemple : Fcfa::format(60000) renvoie "60 000 FCFA".
 *
 * Le montant est toujours un entier (int) : on ne manipule jamais
 * d'argent avec des nombres à virgule, pour éviter les erreurs d'arrondi.
 */
class Fcfa
{
    public static function format(int $amount): string
    {
        $formatted = number_format(
            $amount,
            config('alodo.currency.decimals'),
            ',',
            config('alodo.currency.thousands_separator'),
        );

        return $formatted.' '.config('alodo.currency.symbol');
    }
}
