
<?php

$wallets = [];
$transactions = [];

function addWallet($name, $phone, $solde, $code) {
    global $wallets;
    $wallets[] = [
        'name' => $name,
        'phone' => $phone,
        'solde' => $solde,
        'code' => $code
    ];
}

function trouverWalletPhone($phone) {
    global $wallets;
    foreach ($wallets as $wallet) {
        if ($wallet['phone'] === $phone) {
            return $wallet;
        }
    }
    return null;
}

function retrouverWalletCode($code) {
    global $wallets;
    foreach ($wallets as $wallet) {
        if ($wallet['code'] === $code) {
            return $wallet;
        }
    }
    return null;
}

function updateBalance($phone, $newSolde) {
    global $wallets;
    foreach ($wallets as &$wallet) {
        if ($wallet['phone'] === $phone) {
            $wallet['solde'] = $newSolde;
            break;
        }
    }
    unset($wallet);
}

function addTransaction($phone, $type, $amount, $fees) {
    global $transactions;
    $transactions[] = [
        'phone' => $phone,
        'type' => $type,
        'amount' => $amount,
        'fees' => $fees
    ];
}

function getsTransaction() {
    global $transactions;
    return $transactions;
}

function findWalletByPhone($phone) {
    return trouverWalletPhone($phone);
}

function getTransactions() {
    return getsTransaction();
}

?>