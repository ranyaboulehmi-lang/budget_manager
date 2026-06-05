<?php
class BudgetPartage extends Budget {
    protected $table = 'budgets';
    
    // Récupérer tous les budgets partagés d'un utilisateur (où il est membre)
    public function getBudgetsPartages($utilisateur_id) {
        $stmt = Database::query("
            SELECT b.*, bp.code_invitation 
            FROM budgets b
            JOIN budgets_partages bp ON b.id = bp.budget_id
            JOIN membres m ON b.id = m.budget_id
            WHERE m.utilisateur_id = ?
        ", [$utilisateur_id]);
        return $stmt->fetchAll();
    }
    
    // Récupérer les budgets partagés créés par l'utilisateur
    public function getBudgetsPartagesCrees($utilisateur_id) {
        $stmt = Database::query("
            SELECT b.*, bp.code_invitation 
            FROM budgets b
            JOIN budgets_partages bp ON b.id = bp.budget_id
            WHERE b.proprietaire_id = ?
        ", [$utilisateur_id]);
        return $stmt->fetchAll();
    }
    
    // Récupérer les membres d'un budget partagé
    public function getMembres($budget_id) {
        $stmt = Database::query("
            SELECT u.id, u.nom, u.prenom, u.email, m.role, m.date_adhesion
            FROM membres m
            JOIN utilisateurs u ON m.utilisateur_id = u.id
            WHERE m.budget_id = ?
        ", [$budget_id]);
        return $stmt->fetchAll();
    }
    
    // Calculer le total restant pour un budget partagé
    public function getResteADepenser($budget_id) {
        $budget = $this->find($budget_id);
        if(!$budget) return 0;
        
        $stmt = Database::query("
            SELECT SUM(montant) as total 
            FROM transactions 
            WHERE budget_id = ? AND type = 'depense'
        ", [$budget_id]);
        $totalDepense = $stmt->fetch()->total ?? 0;
        
        return $budget->plafond_global - $totalDepense;
    }
    
    // Rejoindre un budget partagé avec code
    public function rejoindre($utilisateur_id, $code) {
        $stmt = Database::query("SELECT budget_id FROM budgets_partages WHERE code_invitation = ?", [$code]);
        $result = $stmt->fetch();
        
        if($result) {
            // Vérifier si déjà membre
            $check = Database::query("SELECT * FROM membres WHERE utilisateur_id = ? AND budget_id = ?", [$utilisateur_id, $result->budget_id]);
            if(!$check->fetch()) {
                Database::query("INSERT INTO membres (utilisateur_id, budget_id, role) VALUES (?, ?, 'membre')", [$utilisateur_id, $result->budget_id]);
                return true;
            }
        }
        return false;
    }
}