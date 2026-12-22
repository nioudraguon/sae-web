<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boggle en ligne : créer un compte</title>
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
            <h1>Créer un compte</h1>

            <p class="message erreur">Ce pseudo est déjà pris.</p>

            <form method="post" action="inscription.php">
                <label for="pseudo">Pseudo</label>
                <input type="text" id="pseudo" name="pseudo" required maxlength="30" autocomplete="username">

                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" required autocomplete="email">

                <label for="mdp">Mot de passe</label>
                <input type="password" id="mdp" name="mdp" required minlength="12" autocomplete="new-password">

                <label for="mdp2">Confirmer le mot de passe</label>
                <input type="password" id="mdp2" name="mdp2" required minlength="12" autocomplete="new-password">

                <button type="submit">Créer mon compte</button>
            </form>

            <p class="liens">Déjà inscrit ? <a href="index.php">Se connecter</a></p>
        </section>
    </main>

    <footer class="pied">
        <p>SAÉ Boggle, BUT Informatique 2<sup>e</sup> année</p>
    </footer>
</body>
</html>
