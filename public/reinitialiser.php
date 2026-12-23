<?php
require __DIR__ . '/../inc/session.php';
require __DIR__ . '/../inc/bdd.php';
header('Referrer-Policy: no-referrer'); // le navigateur ne transmet pas l'adresse contenant le jeton

$jeton = $_POST['jeton'] ?? $_GET['jeton'] ?? '';
$erreurs = [];

if (!is_string($jeton)) { // protège des attaques
    $jeton = '';
}

$requete = $pdo->prepare('SELECT id, id_utilisateur FROM jeton_reinitialisation WHERE jeton_hache = ? AND date_expiration > NOW() AND date_utilisation IS NULL');
$requete->execute([hash('sha256', $jeton)]);
$resultat = $requete->fetch();

$jeton_valide = ($resultat !== false);
if (!$jeton_valide) {
    $erreurs[] = 'Ce lien n\'est plus valide';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // si on a recu un POST (bouton réinitialiser)

    verifier_csrf();

    $mdp = $_POST['mdp'] ?? '';
    $mdp_confirmation = $_POST['mdp_confirmation'] ?? '';

     // interdiction des valeurs qui ne sont pas du texte
    if (!is_string($mdp) || !is_string($mdp_confirmation)) {

        $mdp= '';$mdp_confirmation = '';

    }
    
    // Test des champs 
    if (mb_strlen($mdp) < 12) { // couvre les cas où certains caractères valent plusieurs octets au lieu d'un
        $erreurs[] = 'Mot de passe trop court (12 caractères minimum)';
    }
    if (strlen($mdp) > 72) {
        $erreurs[] = 'Le mot de passe ne doit pas dépasser 72 caractères.';
    }
    if ($mdp !== $mdp_confirmation) {
        $erreurs[] = 'Le mot de passe doit être identique.';
    }
    
    if (count($erreurs) === 0) { // aucune erreur, changement de mdp possible
        
        try {

            $pdo->beginTransaction();

            $requete = $pdo->prepare('UPDATE jeton_reinitialisation SET date_utilisation = NOW() WHERE id = ? AND date_utilisation IS NULL'); // le jeton ne doit plus pouvoir être réutilisable
            $requete->execute([$resultat['id']]);

            if ($requete->rowCount() !== 1) {
                $pdo->rollBack();
                $erreurs[] = 'Ce lien n\'est plus valide.';
            } else {

                $requete = $pdo->prepare('UPDATE utilisateur SET mdp_hache = ? WHERE id = ?'); // modification du mdp dans la BDD
                $requete->execute([password_hash($mdp, PASSWORD_DEFAULT), $resultat['id_utilisateur']]);
                $pdo->commit();
                header('Location: index.php?reinitialise=1');
                exit;

            }

        } catch (PDOException $e) {

            $pdo->rollBack(); // annule la requête s'il y a une erreur
            error_log('Réinitialisation impossible : ' . $e->getMessage());
            $erreurs[] = 'Réinitialisation impossible pour le moment.';

        }
        
    }

}

?>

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

            <?php foreach ($erreurs as $erreur): ?>
                <p class="message erreur"><?= htmlspecialchars($erreur) ?></p>
            <?php endforeach; ?>

            <?php if ($jeton_valide): ?> <!-- Formulaire affiché seulement si le lien est valide -->

            <form method="post" action="reinitialiser.php">

                <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">

                <!-- Jeton transmis par le lien de réinitialisation -->
                <input type="hidden" name="jeton" value="<?= htmlspecialchars($jeton) ?>">

                <label for="mdp">Nouveau mot de passe</label>
                <input type="password" id="mdp" name="mdp" required minlength="12" autocomplete="new-password">

                <label for="mdp_confirmation">Confirmer le mot de passe</label>
                <input type="password" id="mdp_confirmation" name="mdp_confirmation" required minlength="12" autocomplete="new-password">

                <button type="submit">Enregistrer</button>
            </form>

            <?php endif; ?>

            <p class="liens"><a href="index.php">Retour à la connexion</a></p>
        </section>
    </main>

    <footer class="pied">
        <p>SAÉ Boggle, BUT Informatique 2<sup>e</sup> année</p>
    </footer>
</body>
</html>
