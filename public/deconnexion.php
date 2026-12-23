<?php
require __DIR__ . '/../inc/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { // SI on n'a PAS reçu POST

    header('Location: index.php');
    exit;

}
verifier_csrf();
$_SESSION = []; // on vide les données de la session

// Suppression du cookie de session dans le navigateur
$parametres = session_get_cookie_params(); // récupère les réglages du cookie actuel (défini dans session.php)
setcookie(session_name(), '', [ 

    'expires' => time() - 3600, // temps obligatoire déjà passé, donc supprime par défaut le cookie
    'path' => $parametres['path'],
    'secure' => $parametres['secure'],
    'httponly' => $parametres['httponly'],
    'samesite' => $parametres['samesite'],

]);

session_destroy();
header('Location: index.php');
exit;