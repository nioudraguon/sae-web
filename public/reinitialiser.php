<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boggle en ligne : nouveau mot de passe</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="entete">
        <a href="index.php" class="logo">
            <span class="de">B</span><span class="de">O</span><span class="de">G</span><span class="de">G</span><span class="de">L</span><span class="de">E</span>
        </a>
    </header>

    <main>
        <section class="carte">
            <h1>Nouveau mot de passe</h1>

            <p class="message erreur">Ce lien n'est plus valide.</p>

            <form method="post" action="reinitialiser.php">
                <!-- Jeton transmis par le lien de réinitialisation -->
                <input type="hidden" name="jeton" value="">

                <label for="mdp">Nouveau mot de passe</label>
                <input type="password" id="mdp" name="mdp" required minlength="12" autocomplete="new-password">

                <label for="mdp2">Confirmer le mot de passe</label>
                <input type="password" id="mdp2" name="mdp2" required minlength="12" autocomplete="new-password">

                <button type="submit">Enregistrer</button>
            </form>

            <p class="liens"><a href="index.php">Retour à la connexion</a></p>
        </section>
    </main>

    <footer class="pied">
        <p>SAÉ Boggle, BUT Informatique 2<sup>e</sup> année</p>
    </footer>
</body>
</html>
