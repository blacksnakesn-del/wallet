
<?php 

/**
 * Valide les données de création d'un portefeuille
 */
function validateWalletData($name, $phone, $solde, $code) {
    if (empty($name) || strlen($name) < 2) {
        return false;
    }
    if (empty($phone) || !validatePhoneNumber($phone)) {
        return false;
    }
    if (!is_numeric($solde) || $solde < 0) {
        return false;
    }
    if (empty($code) || strlen($code) < 3) {
        return false;
    }
    return true;
}

/**
 * Valide un montant positif et raisonnable
 */
function validatePositiveAmount($amount) {
    if (!is_numeric($amount) || $amount <= 0) {
        return false;
    }
    if ($amount > 10000000) { // Limite max : 10 millions CFA
        return false;
    }
    return true;
}

/**
 * Valide un numéro de téléphone (format simple : 10 chiffres)
 */
function validatePhoneNumber($phone) {
    $phone = preg_replace('/[^0-9]/', '', $phone);
    return strlen($phone) >= 9 && strlen($phone) <= 13;
}

/**
 * Valide un code PIN (au moins 3 caractères)
 */
function validatePin($pin) {
    return !empty($pin) && strlen($pin) >= 3 && strlen($pin) <= 10;
}

/**
 * Vérifie qu'un PIN est correct
 */
function verifyPin($providedPin, $storedPin) {
    return $providedPin === $storedPin;
}

/**
 * Valide un nom (au moins 2 caractères)
 */
function validateName($name) {
    return !empty($name) && strlen($name) >= 2 && strlen($name) <= 50;
}

?>