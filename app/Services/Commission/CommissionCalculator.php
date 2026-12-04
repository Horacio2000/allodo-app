<?php

namespace App\Services\Commission;

use InvalidArgumentException;

/**
 * Calcule la commission du responsable pour un tour (specs, section 4.4).
 *
 * « Sans effet de bord » : cette classe ne lit pas et n'écrit pas en base.
 * Elle reçoit des nombres et renvoie des nombres. C'est ce qui la rend
 * facile à tester, et réutilisable partout (écran, reçu PDF, future API).
 *
 * Tous les montants sont des entiers en FCFA.
 */
class CommissionCalculator
{
    /**
     * @param  int  $amount  montant de la cotisation par main (FCFA)
     * @param  int  $totalShares  nombre total de mains dans le tour
     * @param  string  $mode  fixed (FCFA), percent (points de base : 500 = 5 %), share (nombre de parts)
     * @param  int  $value  valeur de la commission, selon le mode
     * @param  string  $payer  beneficiary (déduite de la cagnotte) ou members (supplément par main)
     */
    public function calculate(int $amount, int $totalShares, string $mode, int $value, string $payer): CommissionBreakdown
    {
        if ($amount < 0 || $totalShares < 1 || $value < 0) {
            throw new InvalidArgumentException('Montant, nombre de mains ou valeur invalide.');
        }

        // Cagnotte brute = montant × nombre total de mains (RM-06)
        $gross = $amount * $totalShares;

        $commission = match ($mode) {
            'fixed' => $value,
            'percent' => intdiv($gross * $value, 10_000), // arrondi à l'entier inférieur
            'share' => $amount * $value,
            default => throw new InvalidArgumentException("Mode de commission inconnu : $mode"),
        };

        return match ($payer) {
            // Le bénéficiaire du tour supporte la commission : elle est retirée de sa cagnotte.
            'beneficiary' => new CommissionBreakdown(
                gross: $gross,
                commission: $commission,
                net: $gross - $commission,
                supplementPerShare: 0,
            ),
            // Les membres la supportent : chaque main paie un petit supplément,
            // arrondi à l'entier supérieur ; le bénéficiaire reçoit la cagnotte entière.
            'members' => new CommissionBreakdown(
                gross: $gross,
                commission: $commission,
                net: $gross,
                // Division arrondie au-dessus, en restant sur des entiers (pas de float).
                supplementPerShare: intdiv($commission + $totalShares - 1, $totalShares),
            ),
            default => throw new InvalidArgumentException("Payeur de commission inconnu : $payer"),
        };
    }
}
