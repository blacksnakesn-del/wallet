
<?php

require_once 'repository.php';
require_once 'validator.php';

function créerWallet($name, $phone, $solde, $code) {
    if (!validateWalletData($name, $phone, $solde, $code)) {
        return "Erreur: Données invalides! Réessayez.";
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
    if (!validatePositiveAmount($amount)) {
        return "Erreur: Montant invalide!";
    }

    $wallet = trouverWalletPhone($phone);
    if ($wallet === null) {
        return "Erreur: Wallet introuvable!";
    }

    $newBalance = $wallet['solde'] + $amount;
    updateBalance($phone, $newBalance);
    addTransaction($phone, "Dépôt", $amount, 0);
    return "Dépôt effectué!";
}

function withdraw($phone, $amount) {
    if (!validatePositiveAmount($amount)) {
        return "Erreur : montant invalide.";
    }

    $wallet = findWalletByPhone($phone);
    if ($wallet === null) {
        return "Erreur : wallet introuvable.";
    }

    $fees = calculateFees($amount);
    $total = $amount + $fees;

    if ($wallet['solde'] < $total) {
        return "Erreur : solde insuffisant.";
    }

    updateBalance($phone, $wallet['solde'] - $total);
    addTransaction($phone, "Retrait", $amount, $fees);
    return "Retrait effectué avec frais de $fees CFA.";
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