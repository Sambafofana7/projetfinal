<?php

class Utilisateur {
    private $db;

    public function __construct() {
        global $db;
        $this->db = $db;
    }

    public function findByEmail($email) {
        $stmt = $this->db->prepare('SELECT * FROM utilisateurs WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        return $stmt->fetch();
    }

    public function connecter($email, $mdp) {
        $user = $this->findByEmail($email);
        if (!$user) return false;
        if (!password_verify($mdp, $user['mot_de_passe'])) return false;
        return $user;
    }

    // pas eut le temps de faire la liste et la creation depuis l'interface
}
?>
