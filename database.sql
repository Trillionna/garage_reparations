CREATE DATABASE IF NOT EXISTS garage_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE garage_db;

CREATE TABLE IF NOT EXISTS reparations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    plaque_immatriculation VARCHAR(50) NOT NULL,
    nom_client VARCHAR(150) NOT NULL,
    heures_travail INT NOT NULL,
    type_intervention ENUM(
        'DIAGNOSTIC',
        'MECANIQUE',
        'CARROSSERIE'
    ) NOT NULL,
    statut ENUM(
        'EN_ATTENTE',
        'TERMINEE'
    ) NOT NULL DEFAULT 'EN_ATTENTE'
);