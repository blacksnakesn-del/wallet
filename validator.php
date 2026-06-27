
<?php 

function validateWalletData($name, $phone, $solde, $code) {
    return !empty($name) && !empty($phone) && $solde >= 0 && !empty($code);
}

function validatePositiveAmount($amount) {
    return $amount > 0;
}

?>