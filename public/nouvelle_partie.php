<?php // Impossible d'accéder à cette page sans connexion
require __DIR__ . '/../inc/session.php'; 
exiger_connexion();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boggle en ligne : nouvelle partie</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="entete">
        <a href="parties.php" class="logo">
            <span class="de">B</span><span class="de">O</span><span class="de">G</span><span class="de">G</span><span class="de">L</span><span class="de">E</span>
        </a>
    </header>

    <main>
        <section class="carte">
            <h1>Grille en préparation</h1>
            <p>La partie commence bientôt.</p>

            <!-- Grille provisoire en attente du moteur de jeu -->
            <div class="grille" aria-hidden="true">
                <span class="de">?</span><span class="de">?</span><span class="de">?</span><span class="de">?</span>
                <span class="de">?</span><span class="de">?</span><span class="de">?</span><span class="de">?</span>
                <span class="de">?</span><span class="de">?</span><span class="de">?</span><span class="de">?</span>
                <span class="de">?</span><span class="de">?</span><span class="de">?</span><span class="de">?</span>
            </div>

            <p class="liens"><a href="parties.php">Retour à mes parties</a></p>
        </section>
    </main>

    <footer class="pied">
        <p>SAÉ Boggle, BUT Informatique 2<sup>e</sup> année</p>
    </footer>
</body>
</html>
