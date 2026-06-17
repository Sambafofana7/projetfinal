<?php

class CommandeController extends BaseController {
    private $model;

    public function __construct() {
        $this->model = new Commande();
    }

    public function aPreparer() {
        $this->verifierConnexion();
        if (!in_array($_SESSION['user']['role'], ['preparation', 'admin'])) {
            header('Location: /wakdo-back/login');
            exit;
        }
        $commandes = $this->model->asPreparer();
        require __DIR__ . '/../../views/commandes/a_preparer.php';
    }

    public function aRemettre() {
        $this->verifierConnexion();
        if (!in_array($_SESSION['user']['role'], ['accueil', 'admin'])) {
            header('Location: /wakdo-back/login');
            exit;
        }
        $commandes = $this->model->aRemettre();
        require __DIR__ . '/../../views/commandes/a_remettre.php';
    }

    public function marquerPreparee() {
      $this->verifierConnexion();
      if (!in_array($_SESSION['user']['role'], ['preparation', 'admin'])) {
        header('Location: /wakdo-back/login');
        exit;
      }
      $id = (int) ($_POST['id'] ?? 0);
      if ($id) {
		$this->model->changerStatut($id, 'preparee');
      }
      header('Location: /wakdo-back/commandes/preparer');
      exit;
    }

    public function marquerLivree() {
        $this->verifierConnexion();
        if (!in_array($_SESSION['user']['role'], ['accueil', 'admin'])) {
            header('Location: /wakdo-back/login');
            exit;
        }
        $id = (int) ($_POST['id'] ?? 0);
        if ($id) {
            $this->model->changerStatut($id, 'livree');
        }
        header('Location: /wakdo-back/commandes/remettre');
        exit;
    }
}
