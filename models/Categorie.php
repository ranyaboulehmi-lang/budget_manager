<?php
class Categorie extends Model {
    protected $table = 'categories';
    
    public function findByUser($utilisateur_id) {
        $stmt = Database::query("SELECT * FROM categories WHERE proprietaire_id = ?", [$utilisateur_id]);
        return $stmt->fetchAll();
    }
    
    public function getCategoriesWithDepenses($utilisateur_id) {
        $stmt = Database::query("
            SELECT c.*, 
                   COALESCE(SUM(t.montant), 0) as depenses
            FROM categories c
            LEFT JOIN transactions t ON c.id = t.categorie_id AND t.type = 'depense'
            WHERE c.proprietaire_id = ?
            GROUP BY c.id
        ", [$utilisateur_id]);
        return $stmt->fetchAll();
    }
    
    public function getTotalDepensesByCategorie($categorie_id, $utilisateur_id) {
        $stmt = Database::query("
            SELECT SUM(montant) as total 
            FROM transactions 
            WHERE categorie_id = ? AND utilisateur_id = ? AND type = 'depense'
        ", [$categorie_id, $utilisateur_id]);
        $result = $stmt->fetch();
        return $result->total ?? 0;
    }
}