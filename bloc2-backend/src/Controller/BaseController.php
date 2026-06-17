<?php

// classe parente (pour pas répéter le check session)
class BaseController {

    protected function verifierConnexion() {
        if (!isset($_SESSION['user'])) {
            header('Location: /wakdo-back/login');
            exit;
        }
    }
}
