<?php

session_start();

require_once __DIR__ . "/controllers/ReparationController.php";

try {
    $controller = new ReparationController();
} catch (PDOException $exception) {
    die(
        "Erreur de connexion à MySQL : "
        . $exception->getMessage()
    );
}

$action = $_GET["action"] ?? "accueil";

if (
    $action === "enregistrer"
    && $_SERVER["REQUEST_METHOD"] === "POST"
) {
    $plaque = $_POST["plaque"] ?? "";
    $client = $_POST["client"] ?? "";
    $heures = (int) ($_POST["heures"] ?? 0);
    $type = $_POST["type_intervention"] ?? "";

    $resultat = $controller->enregistrer(
        $plaque,
        $client,
        $heures,
        $type
    );

    $_SESSION["message"] = $resultat["message"];
    $_SESSION["succes"] = $resultat["succes"];

    header("Location: index.php");
    exit;
}

if (
    $action === "terminer"
    && $_SERVER["REQUEST_METHOD"] === "POST"
) {
    $id = (int) ($_POST["id"] ?? 0);

    $resultat = $controller->cloturer($id);

    $_SESSION["message"] = $resultat["message"];
    $_SESSION["succes"] = $resultat["succes"];

    header("Location: index.php");
    exit;
}

$reparations = $controller->afficherEnAttente();
$chiffreAffaires = $controller->calculerChiffreAffaires();
$interventionFrequente = $controller->plusFrequente();

$message = $_SESSION["message"] ?? null;
$succes = $_SESSION["succes"] ?? false;

unset($_SESSION["message"]);
unset($_SESSION["succes"]);

require_once __DIR__ . "/views/web/accueil.php";