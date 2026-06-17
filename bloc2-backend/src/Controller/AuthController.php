<?php

class AuthController {

    public function login() {
        $erreur = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $mdp = $_POST['mot_de_passe'] ?? '';

            $model = new Utilisateur();
            $user = $model->connecter($email, $mdp);

            if ($user) {
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'nom' => $user['nom'],
                    'prenom' => $user['prenom'],
                    'role' => $user['role']
                ];
                header('Location: /wakdo-back/dashboard');
                exit;
            }
            $erreur = 'Identifiants incorrect';
        }

        require __DIR__ . '/../../views/auth/login.php';
    }

    public function logout() {
        session_destroy();
        header('Location: /wakdo-back/login');
        exit;
    }
}
