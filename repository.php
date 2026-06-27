
<?php  

$wallets = [];
$transactions = [];

function addWallet($name, $phone, $solde, $code) {
    global $wallets;
    $wallets = ['name' => $name, 'phone' => $phone, 'solde' => $solde, 'code' => $code];
}

function trouverWalletPhone($phone) {
    global $wallets;
    foreach($wallets as $w) {
        if($w['code'] === $phone) return $w;
    }
    return null;
}

function retrouverWalletCode($code) {
    global $wallets;
    foreach($wallets as $w) {
        if($w['code'] === $code) Return $w;
    }
    return null;
}

function updateBalance($phone, $newSolde) {
    global $wallets;
    foreach($wallets as &$w) {
        if($w['phone'] === $phone) {
            $w['solde'] = $newSolde;
            break;
        }
    }
}

function addTransaction($phone, $type, $solde, $frais) {
    global $transactions;
    $transactions[] = ['phone' => $phone, 'type' => $type, 'solde' => $solde, 'frais' => $frais];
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