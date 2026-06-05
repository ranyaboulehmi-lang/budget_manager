<?php
class Transaction extends Model {
    protected $table = 'transactions';
    
    public function getTotalRevenu($utilisateur_id) {
        $stmt = Database::query("SELECT SUM(montant) as total FROM transactions WHERE utilisateur_id = ? AND type = 'revenu'", [$utilisateur_id]);
        $result = $stmt->fetch();
        return $result->total ?? 0;
    }
    
    public function getTotalDepense($utilisateur_id) {
        $stmt = Database::query("SELECT SUM(montant) as total FROM transactions WHERE utilisateur_id = ? AND type = 'depense'", [$utilisateur_id]);
        $result = $stmt->fetch();
        return $result->total ?? 0;
    }
    
    public function getTotalDepenseByBudget($budget_id) {
        $stmt = Database::query("SELECT SUM(montant) as total FROM transactions WHERE budget_id = ? AND type = 'depense'", [$budget_id]);
        $result = $stmt->fetch();
        return $result->total ?? 0;
    }
    
    public function getDepensesParCategorie($utilisateur_id) {
        $stmt = Database::query("
            SELECT c.nom as categorie, SUM(t.montant) as total, c.plafond
            FROM transactions t
            JOIN categories c ON t.categorie_id = c.id
            WHERE t.utilisateur_id = ? AND t.type = 'depense'
            GROUP BY c.id
        ", [$utilisateur_id]);
        return $stmt->fetchAll();
    }
    
    public function getDepensesParMois($utilisateur_id, $limit = 6) {
        $stmt = Database::query("
            SELECT 
                DATE_FORMAT(date, '%b') as mois,
                SUM(montant) as total
            FROM transactions
            WHERE utilisateur_id = ? AND type = 'depense'
            GROUP BY DATE_FORMAT(date, '%Y-%m')
            ORDER BY date DESC
            LIMIT " . intval($limit)
        , [$utilisateur_id]);
        $results = $stmt->fetchAll();
        return array_reverse($results);
    }
    
    public function getRecentTransactions($utilisateur_id, $limit = 5) {
        $stmt = Database::query("
            SELECT t.*, c.nom as categorie_nom 
            FROM transactions t
            LEFT JOIN categories c ON t.categorie_id = c.id
            WHERE t.utilisateur_id = ?
            ORDER BY t.date DESC
            LIMIT " . intval($limit)
        , [$utilisateur_id]);
        return $stmt->fetchAll();
    }
    
    public function getTransactionsByBudget($budget_id) {
        $stmt = Database::query("
            SELECT t.*, c.nom as categorie_nom 
            FROM transactions t
            LEFT JOIN categories c ON t.categorie_id = c.id
            WHERE t.budget_id = ?
            ORDER BY t.date DESC
        ", [$budget_id]);
        return $stmt->fetchAll();
    }
    
    public function getTransactionsByCategorie($categorie_id) {
        $stmt = Database::query("
            SELECT * FROM transactions 
            WHERE categorie_id = ?
            ORDER BY date DESC
        ", [$categorie_id]);
        return $stmt->fetchAll();
    }
}