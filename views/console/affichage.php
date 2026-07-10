<?php

function afficherMessage(array $resultat): void
{
    echo PHP_EOL;

    if ($resultat["succes"]) {
        echo "[SUCCES] ";
    } else {
        echo "[ERREUR] ";
    }

    echo $resultat["message"] . PHP_EOL;
}

function afficherReparations(array $reparations): void
{
    echo PHP_EOL;
    echo "===== VEHICULES EN ATTENTE =====" . PHP_EOL;

    if (empty($reparations)) {
        echo "Aucun véhicule en attente de réparation." . PHP_EOL;
        return;
    }

    foreach ($reparations as $reparation) {
        echo "ID           : " . $reparation["id"] . PHP_EOL;
        echo "Plaque       : " . $reparation["plaque_immatriculation"] . PHP_EOL;
        echo "Client       : " . $reparation["nom_client"] . PHP_EOL;
        echo "Heures       : " . $reparation["heures_travail"] . PHP_EOL;
        echo "Intervention : " . $reparation["type_intervention"] . PHP_EOL;
        echo "Statut       : " . $reparation["statut"] . PHP_EOL;
        echo "----------------------------------------------" . PHP_EOL;
    }
}

function afficherChiffreAffaires(int $total): void
{
    echo PHP_EOL;
    echo "===== CHIFFRE D'AFFAIRES =====" . PHP_EOL;
    echo number_format($total, 0, ",", " ") . " FCFA" . PHP_EOL;
}

function afficherIntervention(?array $intervention): void
{
    echo PHP_EOL;
    echo "===== INTERVENTION LA PLUS FREQUENTE =====" . PHP_EOL;

    if ($intervention === null) {
        echo "Aucune intervention enregistrée." . PHP_EOL;
        return;
    }

    echo "Type   : " . $intervention["type_intervention"] . PHP_EOL;
    echo "Nombre : " . $intervention["nombre"] . PHP_EOL;
}