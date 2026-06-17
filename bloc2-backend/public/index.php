<?php
session_start();

require_once __DIR__ . '/../src/Core/Database.php';
require_once __DIR__ . '/../src/Core/Router.php';
require_once __DIR__ . '/../src/Model/Utilisateur.php';
require_once __DIR__ . '/../src/Model/Commande.php';
require_once __DIR__ . '/../src/Model/Produit.php';
require_once __DIR__ . '/../src/Controller/BaseController.php';
require_once __DIR__ . '/../src/Controller/AuthController.php';
require_once __DIR__ . '/../src/Controller/CommandeController.php';
require_once __DIR__ . '/../src/Controller/ProduitController.php';
require_once __DIR__ . '/../src/Controller/UtilisateurController.php';

$router = new Router();

$router->get('/login', ['AuthController', 'login']);
$router->post('/login', ['AuthController', 'login']);
$router->get('/logout', ['AuthController', 'logout']);

$router->get('/commandes/preparer', ['CommandeController', 'aPreparer']);
$router->post('/commandes/preparer', ['CommandeController', 'marquerPreparee']);
$router->get('/commandes/remettre', ['CommandeController', 'aRemettre']);
$router->post('/commandes/remettre', ['CommandeController', 'marquerLivree']);

$router->get('/produits', ['ProduitController', 'liste']);
$router->get('/produits/form', ['ProduitController', 'form']);
$router->post('/produits/form', ['ProduitController', 'form']);
$router->get('/produits/supprimer', ['ProduitController', 'supprimer']);

$router->get('/utilisateurs', ['UtilisateurController', 'liste']);
$router->get('/utilisateurs/creer', ['UtilisateurController', 'creer']);
$router->post('/utilisateurs/creer', ['UtilisateurController', 'creer']);
$router->get('/utilisateurs/supprimer', ['UtilisateurController', 'supprimer']);

$router->get('/dashboard', function() {
    if (!isset($_SESSION['user'])) {
        header('Location: /wakdo-back/login');
        exit;
    }
    require __DIR__ . '/../views/home.php';
});

$router->dispatch();
