<?php // Impossible d'accéder à cette page sans connexion
require __DIR__ . '/../inc/session.php'; 
exiger_connexion();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boggle en ligne : mes parties</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="entete">
        <a href="parties.php" class="logo">
            <span class="de">B</span><span class="de">O</span><span class="de">G</span><span class="de">G</span><span class="de">L</span><span class="de">E</span>
        </a>
        <div class="compte">
            <span>Connecté : <strong><?= htmlspecialchars($_SESSION['pseudo']) ?></strong></span>
            <form method="post" action="deconnexion.php">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
                <button type="submit" class="bouton-secondaire">Se déconnecter</button>
            </form>
        </div>
    </header>

    <main>
        <section class="carte large">
            <h1>Mes parties</h1>

            <a href="nouvelle_partie.php" class="bouton">Nouvelle partie</a>

            <!-- Données fictives saisies en dur -->
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Grille</th>
                        <th>Joueurs</th>
                        <th>Mon score</th>
                        <th>Résultat</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>18/12/2026</td>
                        <td>4 × 4</td>
                        <td>3</td>
                        <td>42</td>
                        <td>Gagnée</td>
                    </tr>
                    <tr>
                        <td>15/12/2026</td>
                        <td>5 × 5</td>
                        <td>2</td>
                        <td>27</td>
                        <td>Perdue</td>
                    </tr>
                    <tr>
                        <td>10/12/2026</td>
                        <td>4 × 4</td>
                        <td>4</td>
                        <td>35</td>
                        <td>Gagnée</td>
                    </tr>
                </tbody>
            </table>
        </section>
    </main>

    <footer class="pied">
        <p>SAÉ Boggle, BUT Informatique 2<sup>e</sup> année</p>
    </footer>
</body>
</html>
