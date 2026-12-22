<?php
// Démarrage de la session avec un cookie protégé
$https = str_starts_with((string)getenv('APP_URL'), 'https://');

ini_set('session.use_strict_mode', '1'); // refuse session inventé par le visiteur
session_set_cookie_params([
    
    'lifetime' => 0, // cookie supprimé à la fermeture du navigateur
    'path' => '/', // cookie envoyé pour toutes les pages du site
    'secure' => $https, // envoyé à https, si $https est true
    'httponly' => true, // JS ne peut pas lire , protection contre vol par XSS
    'samesite' => 'Lax', // cookie pas envoyé lors des POST venant d'un autre site (protection contre le CSRF)

]);
session_start(); // récupère ou créer la session

// Redirection vers l'accueil si aucun utilisateur n'est connecté
function exiger_connexion(): void 
{

    if (!isset($_SESSION['id'])) {
        header('Location: index.php');
        exit;
    }

}