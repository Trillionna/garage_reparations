<?php

$host = "127.0.0.1";
$user = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;charset=utf8mb4",
        $user,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]
    );

    $sql = file_get_contents(__DIR__ . "/database.sql");

    if ($sql === false) {
        throw new Exception("Le fichier database.sql est introuvable.");
    }

    $instructions = preg_split('/;\s*(?:\r?\n|$)/', $sql);

    foreach ($instructions as $instruction) {
        $instruction = trim($instruction);

        if ($instruction !== "") {
            $pdo->exec($instruction);
        }
    }

    echo PHP_EOL;
    echo "Base garage_db créée avec succès." . PHP_EOL;

} catch (PDOException $exception) {
    echo PHP_EOL;
    echo "ERREUR MYSQL : " . $exception->getMessage() . PHP_EOL;
    echo PHP_EOL;
    echo "Vérifiez que MySQL est installé et démarré." . PHP_EOL;
}
