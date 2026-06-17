<?php

class Commande {
    private $db;

    public function __construct() {
        global $db;
        $this->db = $db;
    }

    public function toutes() {
        return $this->db->query(
            'SELECT c.*, COUNT(lc.id) as nb_lignes
             FROM commandes c
             LEFT JOIN lignes_commande lc ON lc.commande_id = c.id
             GROUP BY c.id
             ORDER BY c.created_at DESC'
        )->fetchAll();
    }

    public function asPreparer() {
        // recup les commandes en attente
        $commandes = $this->db->query(
            'SELECT * FROM commandes WHERE statut = "en_attente" ORDER BY created_at ASC'
        )->fetchAll();

        // pour chaque commande on va chercher les lignes (a optimiser plus tard)
        foreach ($commandes as $i => $cmd) {
            $stmt = $this->db->prepare(
                'SELECT lc.quantite, p.nom
                 FROM lignes_commande lc
                 JOIN produits p ON p.id = lc.produit_id
                 WHERE lc.commande_id = :id'
            );
            $stmt->execute([':id' => $cmd['id']]);
            $lignes = $stmt->fetchAll();

            $detail = '';
            foreach ($lignes as $l) {
                $detail .= $l['quantite'] . 'x ' . $l['nom'] . ' | ';
            }
            $commandes[$i]['detail'] = rtrim($detail, ' | ');
        }

        return $commandes;
    }

    public function aRemettre() {
        return $this->db->query(
            'SELECT * FROM commandes WHERE statut = "preparee" ORDER BY created_at ASC'
        )->fetchAll();
    }

    public function findById($id) {
        $stmt = $this->db->prepare('SELECT * FROM commandes WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function creer($data) {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO commandes (numero_client, type_commande, total, statut)
                 VALUES (:num, :type, :total, "en_attente")'
            );
            $stmt->execute([
                ':num' => $data['numero_client'],
                ':type' => $data['type'],
                ':total' => $data['total']
            ]);
            $id = $this->db->lastInsertId();

            foreach ($data['articles'] as $article) {
                $stmtLigne = $this->db->prepare(
                    'INSERT INTO lignes_commande (commande_id, produit_id, quantite, prix_unitaire)
                     VALUES (:cmd, :prod, :qte, :prix)'
                );
                $stmtLigne->execute([
                    ':cmd' => $id,
                    ':prod' => $article['produit_id'],
                    ':qte' => $article['quantite'],
                    ':prix' => $article['prix_unitaire']
                ]);
            }

            $this->db->commit();
            return $id;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function changerStatut($id, $statut) {
        $stmt = $this->db->prepare('UPDATE commandes SET statut = :statut WHERE id = :id');
        $stmt->execute([':statut' => $statut, ':id' => $id]);
    }
}
