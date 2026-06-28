<?php
/**
 * Calcul des frais de retrait selon le montant
 * - 200 CFA (0 à 10 000)
 * - 500 CFA (10 001 à 100 000)
 * - 1% du montant (> 100 000), plafonné à 5000 CFA
 */
function calculerFrais($montant) {
    if ($montant <= 10000) {
        return 200;
    } elseif ($montant <= 100000) {
        return 500;
    } else {
        $frais = $montant * 0.01;
        return ($frais > 5000) ? 5000 : $frais;
    }
}
