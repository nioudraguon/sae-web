<?php
// Connexion à la base PostgreSQL sur Neon
$dsn = 'pgsql:host=' . getenv('DB_HOST') . ';dbname=' . getenv('DB_NAME') . ';sslmode=require';

try {

    $pdo = new PDO($dsn, getenv('DB_USER'), getenv('DB_PASS'),
    [ PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // si une requête échoue, lève une exception (le pdoexception de la connexion se crée toujours si y a une erreur)
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO:: FETCH_ASSOC, // les résultats viennent sous la forme ['nom' => 'eden'], évite doublon par numéro de colonne
    ]);

} catch (PDOException $e) {

    error_log('Connexion à la base impossible : ' . $e->getMessage()); // track les erreurs dans le journal d'erreur du serveur
    http_response_code(500); 
    exit('Service temporairement indisponible.');

}