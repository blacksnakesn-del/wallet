
<?php

require 'repository.php';
require 'validator.php';



function créerWallet($name, $phone, $solde, $code) {

    if(!validateWalletData($name, $phone, $solde, $code)) {
        return "Erreur: Donnée Invalides! Reesayer.";
    }

    if(!trouverWalletPhone($phone) !== null) {
        return "Erreur: Ce numéro est dejas utiliser!";
    }

    if(!retrouverWalletCode($code) !== null) {
        return "Erreur: Ce code exist dejas!";
    }

    addWallet($name, $phone, $solde, $code);
    return "Wallet créer avec success!";

}

function faireDepot($phone, $amount) {

    if(!validatePositiveAmount($amount)) {
        return "Erreur: Montant invalide!";
    }
    $wallet = trouverWalletPhone($phone);
    if($wallet === null) {
        return "Erreur: Wallet introuvable!";
    }

    updateBalance($phone, $wallet['solde'], + $amount);
    addTransaction($phone, "Dépot: ", $amount, 0);
    return "Dépot effectuer!";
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

    if ($wallet['balance'] < $total) {
        return "Erreur : solde insuffisant.";
    }

    updateBalance($phone, $wallet['balance'] - $total);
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
    foreach ($transactions as $t) {
        echo "{$t['phone']} - {$t['type']} : {$t['amount']} CFA (Frais: {$t['fees']} CFA)\n";
    }
}


?>