<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boggle en ligne : mot de passe oublié</title>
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
            <h1>Mot de passe oublié</h1>
            <p>Indiquez l'adresse e-mail de votre compte : vous recevrez un lien pour choisir un nouveau mot de passe.</p>

            <!-- Message identique, que l'adresse soit enregistrée ou non -->
            <p class="message succes">Si un compte utilise cette adresse, un e-mail vient d'être envoyé.</p>

            <form method="post" action="mot_de_passe_oublie.php">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" required autocomplete="email">

                <button type="submit">Envoyer le lien</button>
            </form>

            <p class="liens"><a href="index.php">Retour à la connexion</a></p>
        </section>
    </main>

    <footer class="pied">
        <p>SAÉ Boggle, BUT Informatique 2<sup>e</sup> année</p>
    </footer>
</body>
</html>
