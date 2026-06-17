<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit;

// les classes sont un cran plus haut (public/api -> ../../src)
require_once __DIR__ . '/../../src/Core/Database.php';
require_once __DIR__ . '/../../src/Model/Produit.php';
require_once __DIR__ . '/../../src/Model/Commande.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
// on accepte les deux formes : /wakdo-back/api/xxx (via nginx) ou /api/xxx (acces direct)
$uri = preg_replace('#^(/wakdo-back)?/api#', '', $uri);
$method = $_SERVER['REQUEST_METHOD'];

// produits
if ($method === 'GET' && $uri === '/produits') {
    $model = new Produit();
    echo json_encode($model->pourAPI());
    exit;
}

// categories
if ($method === 'GET' && $uri === '/categories') {
    global $db;
    $cats = $db->query('SELECT * FROM categories ORDER BY position')->fetchAll();
    echo json_encode($cats);
    exit;
}

// envoi commande
if ($method === 'POST' && $uri === '/commandes') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || !isset($data['articles']) || empty($data['articles'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Donnees invalides']);
        exit;
    }

    $model = new Commande();
    $id = $model->creer($data);
    echo json_encode(['success' => true, 'id' => $id]);
    exit;
}

http_response_code(404);
echo json_encode(['error' => 'Route non trouvee']);
