<?php
require __DIR__ . '/../inc/session.php';
require __DIR__ . '/../inc/bdd.php';
require __DIR__ . '/../inc/courrier.php';

$traite = false; // formulaire pas encore traité à ce moment

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verifier_csrf();

    $email = $_POST['email'] ?? '';

    if (!is_string($email)) {
        
        $email = '';

    }

    $email = trim($email);

    // Verification de l'existence de l'utilisateur
    $requete = $pdo->prepare('SELECT id FROM utilisateur WHERE lower(email) = lower(?)');
    $requete->execute([$email]);
    $resultat = $requete->fetch(); 

    if ($resultat !== false) { // si l'utilisateur existe
        $jeton = bin2hex(random_bytes(32));
        $requete = $pdo->prepare("INSERT INTO jeton_reinitialisation (id_utilisateur, jeton_hache, date_expiration) VALUES (?, ?, NOW() + INTERVAL '15 minutes')");
        $requete->execute([$resultat['id'], hash('sha256', $jeton)]); // avec sha 256, il donne toujours le même résultat pour le jeton
        $lien = getenv('APP_URL') . '/reinitialiser.php?jeton=' . $jeton ;
        reinitialisation_mdp($email, $lien);

    }

    $traite = true;



}



?>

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
            <?php if ($traite): ?>
                <p class="message succes">Si un compte utilise cette adresse, un e-mail vient d'être envoyé.</p>
            <?php endif; ?>

            <form method="post" action="mot_de_passe_oublie.php">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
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
