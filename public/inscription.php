<?php
require __DIR__ . '/../inc/bdd.php';
require __DIR__ . '/../inc/session.php';

// Un utilisateur connecté est redirigé vers la page parties.php
if (isset($_SESSION['id'])) {
    header('Location: parties.php');
    exit;
}

$pseudo = '';$email = '';$erreurs= []; // les erreurs peuvent être multiples : pseudo invalide, email invalide, mdp trop court ...

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // si on a recu un POST (bouton créer compte)
    verifier_csrf();

    $pseudo = $_POST['pseudo'] ?? '';
    $email = $_POST['email'] ?? '';
    $mdp = $_POST['mdp'] ?? '';
    $mdp_confirmation = $_POST['mdp_confirmation'] ?? '';

    // interdiction des valeurs qui ne sont pas du texte
    if (!is_string($pseudo) || !is_string($email) || 
        !is_string($mdp) || !is_string($mdp_confirmation)) {

        $pseudo = '';$email = '';$mdp= '';$mdp_confirmation = '';

    }

    // enlève espace inutile au début et à la fin
    $pseudo = trim($pseudo);
    $email = trim($email);

    // Test des champs 
    if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $pseudo)) {

        $erreurs[] = 'Le pseudo doit contenir de 3 à 30 caractères (lettres sans accent, chiffres ou _.)';
    }
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || strlen($email) > 254) {
        $erreurs[] = 'Adresse email invalide.';
    }
    if (mb_strlen($mdp) < 12) { // couvre les cas où certains caractères valent plusieurs octets au lieu d'un
        $erreurs[] = 'Mot de passe trop court (12 caractères minimum)';
    }
    if (strlen($mdp) > 72) {
        $erreurs[] = 'Le mot de passe ne doit pas dépasser 72 caractères.';
    }
    if ($mdp !== $mdp_confirmation) {
        $erreurs[] = 'Le mot de passe doit être identique.';
    }
    
    if (count($erreurs) === 0) { // Si aucune erreur, le compte peut être créé

        $hash = password_hash($mdp, PASSWORD_DEFAULT); // choisit l'algo bcrypt
        try {

            $requete = $pdo->prepare('INSERT INTO utilisateur (nom, email, mdp_hache) VALUES (?, ?, ?)');
            $requete->execute([$pseudo, $email, $hash]);
            header('Location: index.php?inscrit=1');
            exit;

        } catch (PDOException $e) { 

            if ($e->getCode() === '23505') { // erreur d'unicité suite à une requête SQL
                $erreurs[] = 'Ce pseudo ou cette adresse email est déjà utilisé.';
            } else {
                error_log('Inscription impossible : ' . $e->getMessage());
                $erreurs[] = 'Inscription impossible pour le moment.';
            }

        }
    }
}

?>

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

            <?php foreach ($erreurs as $erreur): ?>
                <p class="message erreur"><?=  htmlspecialchars($erreur) ?></p>
            <?php endforeach; ?>

            <form method="post" action="inscription.php">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
                <label for="pseudo">Pseudo</label>
                <input type="text" id="pseudo" name="pseudo" required maxlength="30" autocomplete="username" value="<?= htmlspecialchars($pseudo) ?>"> <!-- Pour que le pseudo reste rempli -->

                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" required autocomplete="email" value="<?=  htmlspecialchars($email) ?>"> <!-- Pour que l'email reste rempli -->

                <label for="mdp">Mot de passe</label>
                <input type="password" id="mdp" name="mdp" required minlength="12" autocomplete="new-password">

                <label for="mdp_confirmation">Confirmer le mot de passe</label>
                <input type="password" id="mdp_confirmation" name="mdp_confirmation" required minlength="12" autocomplete="new-password">

                <button type="submit">Créer mon compte</button>
            </form>

            <p class="liens">Déjà inscrit ? <a href="index.php">Se connecter</a></p>
        </section>
    </main>

    <footer class="pied">
        <p>SAÉ Boggle, BUT Informatique 2<sup>e</sup> année</p>
        <p><a href="confidentialite.php">Données personnelles</a></p>
    </footer>
</body>
</html>
