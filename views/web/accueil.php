<!DOCTYPE html>

<html lang="fr">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Garage automobile</title>

    <link
        rel="stylesheet"
        href="assets/style.css"
    >
</head>

<body>

<header class="entete">
    <div class="conteneur">
        <h1>Garage AutoManager</h1>

        <p>
            Gestion des réparations automobiles
        </p>
    </div>
</header>

<main class="conteneur">

    <?php if ($message !== null): ?>

        <div class="message <?= $succes ? "succes" : "erreur" ?>">
            <?= htmlspecialchars($message) ?>
        </div>

    <?php endif; ?>

    <?php require __DIR__ . "/statistiques.php"; ?>

    <div class="grille">

        <?php require __DIR__ . "/formulaire.php"; ?>

        <?php require __DIR__ . "/liste.php"; ?>

    </div>

</main>

<footer>
    Application PHP POO MVC —
    Gestion des réparations d'un garage automobile
</footer>

</body>

</html>