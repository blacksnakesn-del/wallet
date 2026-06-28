<?php
require_once 'services.php';
require_once 'repository.php';
require_once 'validator.php';

function creerWallet() {
    echo "Téléphone : ";
    $telephone = trim(fgets(STDIN));

    echo "Nom : ";
    $nom = trim(fgets(STDIN));

    echo "Solde initial : ";
    $solde = (int) trim(fgets(STDIN));

    echo "Code secret : ";
    $codeSecret = trim(fgets(STDIN));

    if (!validerWallet($telephone, $nom, $solde, $codeSecret)) {
        echo "Erreur : données invalides. Vérifiez le téléphone, le nom, le solde et le code secret.\n";
        return;
    }

    if (!verifierUnicite($telephone, $codeSecret)) {
        echo "Erreur : le téléphone ou le code secret est déjà utilisé.\n";
        return;
    }

    ajouterWallet($telephone, $nom, $solde, $codeSecret);
    echo "Wallet créé avec succès !\n";
}

function faireDepot() {
    global $wallets;

    echo "Téléphone : ";
    $telephone = trim(fgets(STDIN));

    echo "Montant à déposer : ";
    $montant = (int) trim(fgets(STDIN));

    if (!validatePositiveAmount($montant)) {
        echo "Erreur : montant invalide.\n";
        return;
    }

    $wallet = null;
    foreach ($wallets as &$w) {
        if ($w['telephone'] === $telephone) {
            $wallet = &$w;
            break;
        }
    }

    if (!$wallet) {
        echo "Erreur : téléphone introuvable.\n";
        return;
    }

    $wallet['solde'] += $montant;
    ajouterTransaction($telephone, "Dépôt", $montant, 0);
    echo "Dépôt de $montant CFA effectué. Nouveau solde : {$wallet['solde']} CFA.\n";
}

function faireRetrait() {
    global $wallets;

    echo "Téléphone : ";
    $telephone = trim(fgets(STDIN));

    echo "Montant à retirer : ";
    $montant = (int) trim(fgets(STDIN));

    if (!validatePositiveAmount($montant)) {
        echo "Erreur : montant invalide.\n";
        return;
    }

    $wallet = null;
    foreach ($wallets as &$w) {
        if ($w['telephone'] === $telephone) {
            $wallet = &$w;
            break;
        }
    }

    if (!$wallet) {
        echo "Erreur : téléphone introuvable.\n";
        return;
    }

    $frais = calculerFrais($montant);
    $total = $montant + $frais;

    if ($wallet['solde'] < $total) {
        echo "Erreur : solde insuffisant.\n";
        return;
    }

    $wallet['solde'] -= $total;
    ajouterTransaction($telephone, "Retrait", $montant, $frais);
    echo "Retrait de $montant CFA effectué avec frais de $frais CFA. Nouveau solde : {$wallet['solde']} CFA.\n";
}

function listerTransactions() {
    $transactions = getTransactions();

    if (empty($transactions)) {
        echo "Aucune transaction enregistrée.\n";
        return;
    }

    foreach ($transactions as $transaction) {
        echo "{$transaction['telephone']} - {$transaction['type']} : {$transaction['montant']} CFA (Frais: {$transaction['frais']} CFA)\n";
    }
}
