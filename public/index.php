<?php
require __DIR__ . '/../inc/bdd.php'; // Ouverture de la connexion à la BDD
require __DIR__ . '/../inc/session.php'; // Démarrage ou récupération de la session


// Un utilisateur déjà connecté est envoyé vers la page parties.php
if (isset($_SESSION['id'])) {

    header('Location: parties.php');
    exit;

}

$pseudo = ''; $erreur = '';
$message = isset($_GET['inscrit']) ? 'Compte créé : vous pouvez vous connecter.' : '';
if (isset($_GET['reinitialise'])) {
    $message = 'Mot de passe modifié : vous pouvez vous connecter.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // si on a reçu un POST (le bouton connecter)

    verifier_csrf(); // refuse formulaire si le jeton est absent ou faux (d'un autre site)

    $pseudo = $_POST['pseudo'] ?? '';
    $mdp = $_POST['mdp'] ?? '';

    // Interdiction des valeurs qui ne sont pas du texte
    if (!is_string($pseudo) || !is_string($mdp)) {

        $pseudo = '';
        $mdp = '';

    }

    $pseudo = trim($pseudo); // retire les espaces au début ou à la fin (au cas où il y en a)

    $requete = $pdo->prepare('SELECT id, nom, mdp_hache FROM utilisateur WHERE nom = ?');
    $requete->execute([$pseudo]); // met le pseudo à la place de '?'
    $utilisateur = $requete->fetch(); // récupère une ligne du résultat de la requête (tableau associatif)

    if ($utilisateur !== false && password_verify($mdp, $utilisateur['mdp_hache'])) {

        session_regenerate_id(true);
        $_SESSION['id'] = $utilisateur['id'];
        $_SESSION['pseudo'] = $utilisateur['nom'];
        header('Location: parties.php');
        exit;

    }
    $erreur = 'Pseudo ou mot de passe incorrect'; // charge le message d'erreur dans la partie HTML
}
?>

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
            <?php if ($erreur !== ''): ?>
                <p class="message erreur"><?= htmlspecialchars($erreur) ?></p>
            <?php endif; ?>

            <?php if ($message !== ''): ?>
                <p class="message succes"><?= htmlspecialchars($message) ?></p>
            <?php endif; ?>

            <form method="post" action="index.php">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
                <label for="pseudo">Pseudo</label>
                <input type="text" id="pseudo" name="pseudo" required autocomplete="username" value="<?=  htmlspecialchars($pseudo) ?>"> <!-- Pour que le pseudo reste rempli -->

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
        <p><a href="confidentialite.php">Données personnelles</a></p>
    </footer>
</body>
</html>
