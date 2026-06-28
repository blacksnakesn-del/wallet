

<?php
require_once 'services.php';
require_once 'validator.php';

function handleMenuChoice($choix) {
    switch ($choix) {
        case "1":
            echo "Numéro de téléphone : ";
            $phone = trim(fgets(STDIN));
            echo "Nom du client : ";
            $name = trim(fgets(STDIN));
            echo "Solde initial : ";
            $balance = (int)trim(fgets(STDIN));
            echo "Code secret : ";
            $pin = trim(fgets(STDIN));

            $result = créerWallet($name, $phone, $balance, $pin);
            echo $result . "\n";
            break;

        case "2":
            echo "Numéro de téléphone : ";
            $phone = trim(fgets(STDIN));
            echo "Montant à déposer : ";
            $amount = (int)trim(fgets(STDIN));

            $result = faireDepot($phone, $amount);
            echo $result . "\n";
            break;

        case "3":
            echo "Numéro de téléphone : ";
            $phone = trim(fgets(STDIN));
            echo "Montant à retirer : ";
            $amount = (int)trim(fgets(STDIN));
            echo "Code PIN : ";
            $pin = trim(fgets(STDIN));

            $result = withdraw($phone, $amount, $pin);
            echo $result . "\n";
            break;

        case "4":
            listTransactions();
            break;

        case "0":
            break;

        default:
            echo "Choix invalide, veuillez réessayer\n";
    }
}
