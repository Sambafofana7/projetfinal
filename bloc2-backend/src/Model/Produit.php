<?php

class Produit {
    private $db;

    public function __construct() {
        global $db;
        $this->db = $db;
    }

    public function tous() {
        return $this->db->query(
            'SELECT p.*, c.nom as categorie_nom, c.slug as categorie_slug
             FROM produits p
             JOIN categories c ON c.id = p.categorie_id
             ORDER BY c.nom, p.nom'
        )->fetchAll();
    }

    public function parCategorie($catId) {
        $stmt = $this->db->prepare('SELECT * FROM produits WHERE categorie_id = :id AND disponible = 1');
        $stmt->execute([':id' => $catId]);
        return $stmt->fetchAll();
    }

    public function findById($id) {
        $stmt = $this->db->prepare('SELECT * FROM produits WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // pour l'api
    public function pourAPI() {
        $rows = $this->db->query(
            'SELECT p.id, p.nom, p.prix, p.image, c.slug as categorie
             FROM produits p
             JOIN categories c ON c.id = p.categorie_id
             WHERE p.disponible = 1
             ORDER BY c.nom, p.nom'
        )->fetchAll();

        $result = [];
        foreach ($rows as $row) {
            $result[] = [
                'id' => $row['id'],
                'nom' => $row['nom'],
                'prix' => (float) $row['prix'],
                'image' => $row['image'],
                'categorie' => $row['categorie']
            ];
        }
        return $result;
    }

    public function creer($data) {
        $stmt = $this->db->prepare(
            'INSERT INTO produits (nom, description, prix, image, categorie_id, disponible)
             VALUES (:nom, :desc, :prix, :img, :cat, 1)'
        );
        return $stmt->execute([
            ':nom' => $data['nom'],
            ':desc' => $data['description'] ?? '',
            ':prix' => $data['prix'],
            ':img' => $data['image'] ?? '',
            ':cat' => $data['categorie_id']
        ]);
    }

    public function modifier($id, $data) {
        $stmt = $this->db->prepare(
            'UPDATE produits SET nom=:nom, description=:desc, prix=:prix,
             image=:img, categorie_id=:cat, disponible=:dispo WHERE id=:id'
        );
        return $stmt->execute([
            ':nom' => $data['nom'],
            ':desc' => $data['description'] ?? '',
            ':prix' => $data['prix'],
            ':img' => $data['image'] ?? '',
            ':cat' => $data['categorie_id'],
            ':dispo' => $data['disponible'],
            ':id' => $id
        ]);
    }
}
