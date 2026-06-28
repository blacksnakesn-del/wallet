<?php
function validerWallet($telephone, $nom, $solde, $codeSecret) {
    return validateTelephone($telephone)
        && validateName($nom)
        && validatePositiveAmount($solde)
        && validatePin($codeSecret);
}

function verifierUnicite($telephone, $codeSecret) {
    global $wallets;
    foreach ($wallets as $w) {
        if ($w['telephone'] === $telephone || $w['codeSecret'] === $codeSecret) {
            return false;
        }
    }
    return true;
}

function validateTelephone($telephone) {
    $digits = preg_replace('/[^0-9]/', '', $telephone);
    return strlen($digits) >= 9 && strlen($digits) <= 13;
}

function validateName($nom) {
    return !empty($nom) && mb_strlen($nom) >= 2;
}

function validatePositiveAmount($montant) {
    return is_numeric($montant) && $montant >= 0;
}

function validatePin($codeSecret) {
    return !empty($codeSecret) && strlen($codeSecret) >= 3;
}
