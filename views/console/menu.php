<?php

function afficherMenu(): void
{
    echo PHP_EOL;
    echo "==============================================" . PHP_EOL;
    echo "   GESTION DES REPARATIONS DU GARAGE" . PHP_EOL;
    echo "==============================================" . PHP_EOL;
    echo "1. Enregistrer un nouveau véhicule" . PHP_EOL;
    echo "2. Afficher les véhicules en attente" . PHP_EOL;
    echo "3. Clôturer une réparation" . PHP_EOL;
    echo "4. Calculer le chiffre d'affaires" . PHP_EOL;
    echo "5. Afficher l'intervention la plus fréquente" . PHP_EOL;
    echo "0. Quitter" . PHP_EOL;
    echo "==============================================" . PHP_EOL;
}

function saisirVehicule(): array
{
    echo PHP_EOL;
    echo "===== ENREGISTREMENT D'UN VEHICULE =====" . PHP_EOL;

    $plaque = readline("Plaque d'immatriculation : ");
    $client = readline("Nom du client : ");
    $heures = (int) readline("Nombre d'heures : ");

    echo PHP_EOL;
    echo "1. DIAGNOSTIC" . PHP_EOL;
    echo "2. MECANIQUE" . PHP_EOL;
    echo "3. CARROSSERIE" . PHP_EOL;

    $choixType = readline("Choisissez le type : ");

    switch ($choixType) {
        case "1":
            $type = "DIAGNOSTIC";
            break;

        case "2":
            $type = "MECANIQUE";
            break;

        case "3":
            $type = "CARROSSERIE";
            break;

        default:
            $type = "";
    }

    return [
        "plaque" => $plaque,
        "client" => $client,
        "heures" => $heures,
        "type" => $type
    ];
}