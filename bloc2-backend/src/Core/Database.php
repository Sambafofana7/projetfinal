<?php

// connexion a la base de donnees

$config = require __DIR__ . '/../../config/config.php';

try {
    $db = new PDO(
        "mysql:host={$config['host']};dbname={$config['dbname']};charset=utf8mb4",
        $config['user'],
        $config['pass']
    );
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // on log mais on ne renvoie pas le detail (eviter le leak en prod)
    error_log('PDO connexion KO : ' . $e->getMessage());
    http_response_code(500);
    die('Erreur de connexion à la base de données');
}
