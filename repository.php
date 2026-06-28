<?php
$wallets = [];
$transactions = [];

function ajouterWallet($telephone, $nom, $solde, $codeSecret) {
    global $wallets;
    $wallets[] = [
        'telephone' => $telephone,
        'nom' => $nom,
        'solde' => $solde,
        'codeSecret' => $codeSecret
    ];
}

function trouverWalletParTelephone($telephone) {
    global $wallets;
    foreach ($wallets as $wallet) {
        if ($wallet['telephone'] === $telephone) {
            return $wallet;
        }
    }
    return null;
}

function miseAJourSolde($telephone, $nouveauSolde) {
    global $wallets;
    foreach ($wallets as &$wallet) {
        if ($wallet['telephone'] === $telephone) {
            $wallet['solde'] = $nouveauSolde;
            break;
        }
    }
    unset($wallet);
}

function ajouterTransaction($telephone, $type, $montant, $frais) {
    global $transactions;
    $transactions[] = [
        'telephone' => $telephone,
        'type' => $type,
        'montant' => $montant,
        'frais' => $frais
    ];
}

function getTransactions() {
    global $transactions;
    return $transactions;
}
