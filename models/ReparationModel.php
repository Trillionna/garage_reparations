<?php

class ReparationModel
{
    private PDO $connexion;

    public function __construct()
    {
        $this->connexion = new PDO(
            "mysql:host=localhost;dbname=garage_db;charset=utf8mb4",
            "root",
            ""
        );

        $this->connexion->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );

        $this->connexion->setAttribute(
            PDO::ATTR_DEFAULT_FETCH_MODE,
            PDO::FETCH_ASSOC
        );
    }

    public function ajouter(
        string $plaque,
        string $client,
        int $heures,
        string $type
    ): bool {
        $sql = "INSERT INTO reparations (
                    plaque_immatriculation,
                    nom_client,
                    heures_travail,
                    type_intervention,
                    statut
                )
                VALUES (
                    :plaque,
                    :client,
                    :heures,
                    :type,
                    'EN_ATTENTE'
                )";

        $requete = $this->connexion->prepare($sql);

        return $requete->execute([
            "plaque" => $plaque,
            "client" => $client,
            "heures" => $heures,
            "type" => $type
        ]);
    }

    public function listerEnAttente(): array
    {
        $sql = "SELECT *
                FROM reparations
                WHERE statut = 'EN_ATTENTE'
                ORDER BY id DESC";

        $requete = $this->connexion->query($sql);

        return $requete->fetchAll();
    }

    public function rechercherParId(int $id): ?array
    {
        $sql = "SELECT *
                FROM reparations
                WHERE id = :id
                LIMIT 1";

        $requete = $this->connexion->prepare($sql);

        $requete->execute([
            "id" => $id
        ]);

        $reparation = $requete->fetch();

        return $reparation ?: null;
    }

    public function terminer(int $id): bool
    {
        $sql = "UPDATE reparations
                SET statut = 'TERMINEE'
                WHERE id = :id
                AND statut = 'EN_ATTENTE'";

        $requete = $this->connexion->prepare($sql);

        $requete->execute([
            "id" => $id
        ]);

        return $requete->rowCount() > 0;
    }

    public function listerTerminees(): array
    {
        $sql = "SELECT *
                FROM reparations
                WHERE statut = 'TERMINEE'";

        $requete = $this->connexion->query($sql);

        return $requete->fetchAll();
    }

    public function interventionPlusFrequente(): ?array
    {
        $sql = "SELECT
                    type_intervention,
                    COUNT(*) AS nombre
                FROM reparations
                GROUP BY type_intervention
                ORDER BY nombre DESC
                LIMIT 1";

        $requete = $this->connexion->query($sql);

        $resultat = $requete->fetch();

        return $resultat ?: null;
    }
}