<?php

require_once __DIR__ . "/../models/ReparationModel.php";

class ReparationController
{
    private ReparationModel $model;

    private array $typesAutorises = [
        "DIAGNOSTIC",
        "MECANIQUE",
        "CARROSSERIE"
    ];

    private array $tarifs = [
        "DIAGNOSTIC" => 10000,
        "MECANIQUE" => 25000,
        "CARROSSERIE" => 35000
    ];

    public function __construct()
    {
        $this->model = new ReparationModel();
    }

    public function enregistrer(
        string $plaque,
        string $client,
        int $heures,
        string $type
    ): array {
        $plaque = strtoupper(trim($plaque));
        $client = trim($client);
        $type = strtoupper(trim($type));

        if ($plaque === "") {
            return [
                "succes" => false,
                "message" => "La plaque d'immatriculation est obligatoire."
            ];
        }

        if ($client === "") {
            return [
                "succes" => false,
                "message" => "Le nom du client est obligatoire."
            ];
        }

        if ($heures <= 0) {
            return [
                "succes" => false,
                "message" => "Le nombre d'heures doit être supérieur à 0."
            ];
        }

        if (!in_array($type, $this->typesAutorises, true)) {
            return [
                "succes" => false,
                "message" => "Le type d'intervention est invalide."
            ];
        }

        $resultat = $this->model->ajouter(
            $plaque,
            $client,
            $heures,
            $type
        );

        if ($resultat) {
            return [
                "succes" => true,
                "message" => "Le véhicule a été enregistré avec succès."
            ];
        }

        return [
            "succes" => false,
            "message" => "Erreur pendant l'enregistrement."
        ];
    }

    public function afficherEnAttente(): array
    {
        return $this->model->listerEnAttente();
    }

    public function cloturer(int $id): array
    {
        if ($id <= 0) {
            return [
                "succes" => false,
                "message" => "Identifiant invalide."
            ];
        }

        $reparation = $this->model->rechercherParId($id);

        if ($reparation === null) {
            return [
                "succes" => false,
                "message" => "Réparation introuvable."
            ];
        }

        if ($reparation["statut"] === "TERMINEE") {
            return [
                "succes" => false,
                "message" => "Cette réparation est déjà terminée."
            ];
        }

        $resultat = $this->model->terminer($id);

        if ($resultat) {
            return [
                "succes" => true,
                "message" => "La réparation a été clôturée avec succès."
            ];
        }

        return [
            "succes" => false,
            "message" => "La réparation n'a pas pu être clôturée."
        ];
    }

    public function calculerChiffreAffaires(): int
    {
        $reparations = $this->model->listerTerminees();

        $total = 0;

        foreach ($reparations as $reparation) {
            $type = $reparation["type_intervention"];
            $heures = (int) $reparation["heures_travail"];

            if (isset($this->tarifs[$type])) {
                $total += $this->tarifs[$type] * $heures;
            }
        }

        return $total;
    }

    public function plusFrequente(): ?array
    {
        return $this->model->interventionPlusFrequente();
    }
}