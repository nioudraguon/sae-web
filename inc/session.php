<?php
// Démarrage de la session avec un cookie protégé
$https = str_starts_with((string)getenv('APP_URL'), 'https://');

ini_set('session.use_strict_mode', '1'); // refuse session inventée par le visiteur
session_set_cookie_params([
    
    'lifetime' => 0, // cookie supprimé à la fermeture du navigateur
    'path' => '/', // cookie envoyé pour toutes les pages du site
    'secure' => $https, // envoyé à https, si $https est true
    'httponly' => true, // JS ne peut pas lire , protection contre vol par XSS
    'samesite' => 'Lax', // cookie pas envoyé lors des POST venant d'un autre site (protection contre le CSRF)

]);
session_start(); // récupère ou crée la session

// jeton csrf crée par session une seule fois
if (!isset($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

// Redirection vers l'accueil si aucun utilisateur n'est connecté
function exiger_connexion(): void 
{

    if (!isset($_SESSION['id'])) {
        header('Location: index.php');
        exit;
    }
    header('Cache-control: no-store'); // pour ne pas garder la page en mémoire après une déconnexion

}

// Refuser un formulaire qui vient d'un autre site 
function verifier_csrf() : void {

    $jeton = $_POST['csrf'] ?? ''; 
    if (!is_string($jeton) || !hash_equals($_SESSION['csrf'], $jeton)) { // on compare le jeton de la session et le jeton reçu du POST

        http_response_code(403);
        exit('Requête refusée.');
    } 

}
