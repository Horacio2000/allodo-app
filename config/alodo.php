<?php

/*
|--------------------------------------------------------------------------
| Configuration propre à Alodo
|--------------------------------------------------------------------------
|
| On lit ces valeurs partout dans l'application avec config('alodo.xxx'),
| par exemple config('alodo.currency.symbol') renvoie "FCFA".
|
*/

return [

    // Monnaie : franc CFA de l'Afrique de l'Ouest (code ISO 4217 : XOF).
    // Le FCFA n'a pas de centimes : tous les montants sont des entiers
    // (règle des specs, section 4.1 : jamais de nombres à virgule).
    'currency' => [
        'code' => 'XOF',
        'symbol' => 'FCFA',
        'decimals' => 0,
        'thousands_separator' => ' ', // 60 000 FCFA
    ],

    // Téléphone : numéros béninois à 10 chiffres (préfixe 01),
    // stockés au format international +2290XXXXXXXXX (specs, section 8).
    'phone' => [
        'country' => 'BJ',
        'prefix' => '+229',
    ],

];
