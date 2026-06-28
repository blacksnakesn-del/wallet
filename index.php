

<?php
require_once 'controler.php';

do {
    echo "\n** Menu Distributeur **\n";
    echo "1 - Créer Wallet\n";
    echo "2 - Faire Dépôt\n";
    echo "3 - Faire Retrait\n";
    echo "4 - Lister les Transactions\n";
    echo "0 - Quitter\n";
    echo "Votre choix : ";

    $choix = trim(fgets(STDIN));
    handleMenuChoice($choix);

} while ($choix !== "0");

echo "Merci d'avoir utilisé le système E-Wallet.\n";
