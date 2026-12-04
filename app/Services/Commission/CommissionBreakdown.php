<?php

namespace App\Services\Commission;

/**
 * Résultat du calcul de commission pour un tour (montants en FCFA).
 *
 * « readonly » : une fois créé, l'objet ne peut plus être modifié.
 */
final readonly class CommissionBreakdown
{
    public function __construct(
        public int $gross,              // cagnotte brute
        public int $commission,         // commission du responsable
        public int $net,                // montant reçu par le bénéficiaire du tour
        public int $supplementPerShare, // supplément payé par main (0 si le bénéficiaire paie)
    ) {}
}
