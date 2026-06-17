<?php

class UtilisateurController extends BaseController {

    public function __construct() {
        $this->verifierConnexion();
        if ($_SESSION['user']['role'] !== 'admin') {
            header('Location: /wakdo-back/dashboard');
            exit;
        }
    }

    public function liste() {
        global $db;
        $users = $db->query(
            'SELECT id, nom, prenom, email, role, created_at FROM utilisateurs ORDER BY nom'
        )->fetchAll();
        require __DIR__ . '/../../views/utilisateurs/liste.php';
    }

    public function creer() {
        global $db;
        $erreur = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom    = trim($_POST['nom'] ?? '');
            $prenom = trim($_POST['prenom'] ?? '');
            $email  = trim($_POST['email'] ?? '');
            $mdp    = $_POST['mot_de_passe'] ?? '';
            $role   = $_POST['role'] ?? '';

            if ($nom === '' || $prenom === '' || $email === '' || strlen($mdp) < 6
                || !in_array($role, ['admin', 'preparation', 'accueil'], true)) {
                $erreur = 'Tous les champs sont obligatoires, mot de passe min 6 caractères';
            } else {
                $stmt = $db->prepare('SELECT id FROM utilisateurs WHERE email = :e');
                $stmt->execute([':e' => $email]);
                if ($stmt->fetch()) {
                    $erreur = 'Email déjà utilisé';
                } else {
                    $hash = password_hash($mdp, PASSWORD_DEFAULT);
                    $stmt = $db->prepare(
                        'INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role)
                         VALUES (:n, :p, :e, :m, :r)'
                    );
                    $stmt->execute([
                        ':n' => $nom, ':p' => $prenom, ':e' => $email,
                        ':m' => $hash, ':r' => $role
                    ]);
                    header('Location: /wakdo-back/utilisateurs');
                    exit;
                }
            }
        }

        require __DIR__ . '/../../views/utilisateurs/form.php';
    }

    public function supprimer() {
        global $db;
        $id = (int) ($_GET['id'] ?? 0);
        // garde-fou : on ne supprime pas son propre compte
        if ($id > 0 && $id !== (int) $_SESSION['user']['id']) {
            $stmt = $db->prepare('DELETE FROM utilisateurs WHERE id = :id');
            $stmt->execute([':id' => $id]);
        }
        header('Location: /wakdo-back/utilisateurs');
        exit;
    }
}
