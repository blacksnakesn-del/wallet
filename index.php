<?php
require_once 'controler.php';

do {
    echo "\n=== MENU PRINCIPAL ===\n";
    echo "1. Créer un Wallet\n";
    echo "2. Faire un Dépôt\n";
    echo "3. Faire un Retrait\n";
    echo "4. Lister les Transactions\n";
    echo "0. Quitter\n";
    echo "Choix : ";

    $choix = trim(fgets(STDIN));

    switch ($choix) {
        case "1":
            creerWallet();
            break;
        case "2":
            faireDepot();
            break;
        case "3":
            faireRetrait();
            break;
        case "4":
            listerTransactions();
            break;
        case "0":
            echo "Au revoir !\n";
            exit;
        default:
            echo "Choix invalide, réessayez.\n";
    }
} while (true);
