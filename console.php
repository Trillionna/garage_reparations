<?php

require_once __DIR__ . "/controllers/ReparationController.php";
require_once __DIR__ . "/views/console/menu.php";
require_once __DIR__ . "/views/console/affichage.php";

try {
    $controller = new ReparationController();
} catch (PDOException $exception) {
    echo "Erreur de connexion à MySQL : "
        . $exception->getMessage()
        . PHP_EOL;

    exit;
}

do {
    afficherMenu();

    $choix = readline("Votre choix : ");

    switch ($choix) {
        case "1":
            $donnees = saisirVehicule();

            $resultat = $controller->enregistrer(
                $donnees["plaque"],
                $donnees["client"],
                $donnees["heures"],
                $donnees["type"]
            );

            afficherMessage($resultat);
            break;

        case "2":
            $reparations = $controller->afficherEnAttente();

            afficherReparations($reparations);
            break;

        case "3":
            echo PHP_EOL;

            $id = (int) readline(
                "ID de la réparation à clôturer : "
            );

            $resultat = $controller->cloturer($id);

            afficherMessage($resultat);
            break;

        case "4":
            $total = $controller->calculerChiffreAffaires();

            afficherChiffreAffaires($total);
            break;

        case "5":
            $intervention = $controller->plusFrequente();

            afficherIntervention($intervention);
            break;

        case "0":
            echo PHP_EOL;
            echo "Fermeture du programme." . PHP_EOL;
            break;

        default:
            echo PHP_EOL;
            echo "Choix invalide." . PHP_EOL;
    }

    if ($choix !== "0") {
        readline(
            PHP_EOL
            . "Appuyez sur Entrée pour revenir au menu..."
        );
    }

} while ($choix !== "0");