<?php

class ProduitController extends BaseController {
    private $model;

    public function __construct() {
        $this->verifierConnexion();
        $this->model = new Produit();
        if ($_SESSION['user']['role'] !== 'admin') {
            header('Location: /wakdo-back/login');
            exit;
        }
    }

    public function liste() {
        $produits = $this->model->tous();
        require __DIR__ . '/../../views/produits/liste.php';
    }

    public function form() {
        global $db;

        $produit = null;
        if (isset($_GET['id'])) {
            $produit = $this->model->findById($_GET['id']);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // validation rapide
            $nom = trim($_POST['nom'] ?? '');
            $prix = (float) ($_POST['prix'] ?? 0);
            $catId = (int) ($_POST['categorie_id'] ?? 0);

            if ($nom === '' || $prix <= 0 || $catId <= 0) {
                $erreur = 'Merci de remplir correctement les champs obligatoires';
            } elseif (!empty($_POST['id'])) {
                $this->model->modifier((int) $_POST['id'], $_POST);
                header('Location: /wakdo-back/produits');
                exit;
            } else {
                $this->model->creer($_POST);
                header('Location: /wakdo-back/produits');
                exit;
            }
        }

        $categories = $db->query('SELECT * FROM categories ORDER BY nom')->fetchAll();
        require __DIR__ . '/../../views/produits/form.php';
    }

    public function supprimer() {
        $id = (int) ($_GET['id'] ?? 0);
        if ($id > 0) {
            // pas de methode supprimer sur le model, on fait direct
            global $db;
            $stmt = $db->prepare('DELETE FROM produits WHERE id = :id');
            $stmt->execute([':id' => $id]);
        }
        header('Location: /wakdo-back/produits');
        exit;
    }
}
