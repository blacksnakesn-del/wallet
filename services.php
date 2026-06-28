
<?php

require_once 'repository.php';
require_once 'validator.php';

function créerWallet($name, $phone, $solde, $code) {
    if (!validateName($name)) {
        return "Erreur: Le nom doit avoir au moins 2 caractères!";
    }
    if (!validatePhoneNumber($phone)) {
        return "Erreur: Numéro de téléphone invalide (9-13 chiffres)!";
    }
    if (!is_numeric($solde) || $solde < 0) {
        return "Erreur: Le solde initial doit être un nombre positif!";
    }
    if (!validatePin($code)) {
        return "Erreur: Le code PIN doit avoir 3-10 caractères!";
    }

    if (trouverWalletPhone($phone) !== null) {
        return "Erreur: Ce numéro est déjà utilisé!";
    }

    if (retrouverWalletCode($code) !== null) {
        return "Erreur: Ce code existe déjà!";
    }

    addWallet($name, $phone, $solde, $code);
    return "Wallet créé avec succès!";
}

function faireDepot($phone, $amount) {
    if (!validatePhoneNumber($phone)) {
        return "Erreur: Numéro de téléphone invalide!";
    }
    if (!validatePositiveAmount($amount)) {
        return "Erreur: Montant invalide (doit être > 0)!";
    }

    $wallet = trouverWalletPhone($phone);
    if ($wallet === null) {
        return "Erreur: Wallet introuvable!";
    }

    $newBalance = $wallet['solde'] + $amount;
    updateBalance($phone, $newBalance);
    addTransaction($phone, "Dépôt", $amount, 0);
    return "Dépôt effectué! Montant: $amount CFA. Nouveau solde: $newBalance CFA.";
}

function withdraw($phone, $amount, $pin = null) {
    if (!validatePhoneNumber($phone)) {
        return "Erreur : numéro de téléphone invalide.";
    }
    if (!validatePositiveAmount($amount)) {
        return "Erreur : montant invalide (doit être > 0).";
    }

    $wallet = findWalletByPhone($phone);
    if ($wallet === null) {
        return "Erreur : wallet introuvable.";
    }

    if ($pin === null) {
        return "Erreur : PIN requis pour le retrait.";
    }

    if (!verifyPin($pin, $wallet['code'])) {
        return "Erreur : code PIN incorrect!";
    }

    $fees = calculateFees($amount);
    $total = $amount + $fees;

    if ($wallet['solde'] < $total) {
        return "Erreur : solde insuffisant. Disponible : " . $wallet['solde'] . " CFA, demandé : " . $total . " CFA.";
    }

    updateBalance($phone, $wallet['solde'] - $total);
    addTransaction($phone, "Retrait", $amount, $fees);
    return "Retrait effectué! Montant: $amount CFA, Frais: $fees CFA.";
}

function calculateFees($amount) {
    if ($amount <= 10000) return 200;
    if ($amount <= 100000) return 500;
    $fees = $amount * 0.01;
    return ($fees > 5000) ? 5000 : $fees;
}

function listTransactions() {
    $transactions = getTransactions();
    if (empty($transactions)) {
        echo "Aucune transaction enregistrée.\n";
        return;
    }

    foreach ($transactions as $t) {
        echo "{$t['phone']} - {$t['type']} : {$t['amount']} CFA (Frais: {$t['fees']} CFA)\n";
    }
}

?>