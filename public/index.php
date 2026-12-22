<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boggle en ligne : connexion</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="entete">
        <a href="index.php" class="logo">
            <span class="de">B</span><span class="de">O</span><span class="de">G</span><span class="de">G</span><span class="de">L</span><span class="de">E</span>
        </a>
        <p class="slogan">Trouvez un maximum de mots dans la grille</p>
    </header>

    <main class="accueil">
        <!-- Grille décorative reprenant l'exemple du sujet -->
        <section class="grille" aria-hidden="true">
            <span class="de">E</span><span class="de">U</span><span class="de">E</span><span class="de">S</span>
            <span class="de">O</span><span class="de">I</span><span class="de">N</span><span class="de">I</span>
            <span class="de">I</span><span class="de">J</span><span class="de">E</span><span class="de">L</span>
            <span class="de">M</span><span class="de">I</span><span class="de">A</span><span class="de">E</span>
        </section>

        <section class="carte">
            <h1>Connexion</h1>

            <!-- Zone d'affichage des messages d'erreur ou de confirmation -->
            <p class="message erreur">Pseudo ou mot de passe incorrect.</p>

            <form method="post" action="index.php">
                <label for="pseudo">Pseudo</label>
                <input type="text" id="pseudo" name="pseudo" required autocomplete="username">

                <label for="mdp">Mot de passe</label>
                <input type="password" id="mdp" name="mdp" required autocomplete="current-password">

                <button type="submit">Se connecter</button>
            </form>

            <p class="liens">
                <a href="mot_de_passe_oublie.php">Mot de passe oublié ?</a><br>
                Pas encore de compte ? <a href="inscription.php">Créer un compte</a>
            </p>
        </section>
    </main>

    <footer class="pied">
        <p>SAÉ Boggle, BUT Informatique 2<sup>e</sup> année</p>
    </footer>
</body>
</html>
