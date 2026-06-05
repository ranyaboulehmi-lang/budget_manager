<?php
class Budget extends Model {
    protected $table = 'budgets';
    
    public function findByUser($utilisateur_id) {
        $stmt = Database::query("SELECT * FROM budgets WHERE proprietaire_id = ?", [$utilisateur_id]);
        return $stmt->fetchAll();
    }
    
    public function getTotalBudgete($utilisateur_id) {
        $stmt = Database::query("SELECT SUM(plafond_global) as total FROM budgets WHERE proprietaire_id = ?", [$utilisateur_id]);
        $result = $stmt->fetch();
        return $result->total ?? 0;
    }
    
    public function countBudgetsActifs($utilisateur_id) {
        $stmt = Database::query("SELECT COUNT(*) as total FROM budgets WHERE proprietaire_id = ?", [$utilisateur_id]);
        $result = $stmt->fetch();
        return $result->total ?? 0;
    }
    
    // ========== NOUVELLE MÉTHODE ==========
    public function getBudgetWithDepenses($utilisateur_id) {
        $stmt = Database::query("
            SELECT b.*, 
                   COALESCE(SUM(CASE WHEN t.type = 'depense' THEN t.montant ELSE 0 END), 0) as depenses,
                   COALESCE(SUM(CASE WHEN t.type = 'revenu' THEN t.montant ELSE 0 END), 0) as revenus
            FROM budgets b
            LEFT JOIN transactions t ON b.id = t.budget_id
            WHERE b.proprietaire_id = ?
            GROUP BY b.id
        ", [$utilisateur_id]);
        return $stmt->fetchAll();
    }
    
    public function updateSolde($budget_id, $montant, $type) {
        $budget = $this->find($budget_id);
        if(!$budget) return false;
        
        $nouveauSolde = $budget->solde + ($type == 'revenu' ? $montant : -$montant);
        
        $this->save(['id' => $budget_id, 'solde' => $nouveauSolde]);
        
        // Création des alertes
        $pourcentage = $budget->plafond_global > 0 ? ($nouveauSolde / $budget->plafond_global) * 100 : 0;
        
        if($pourcentage >= 100) {
            $this->creerAlerte($budget_id, 'depassement', 
                "🚨 DÉPASSEMENT ! Le budget '{$budget->nom}' a dépassé son plafond !");
        } elseif($pourcentage >= 80) {
            $this->creerAlerte($budget_id, 'seuil', 
                "⚠️ ATTENTION ! Le budget '{$budget->nom}' a atteint " . round($pourcentage, 1) . "% de son plafond.");
        }
        
        return $nouveauSolde;
    }
    
    private function creerAlerte($budget_id, $type, $message) {
        try {
            Database::query("
                INSERT INTO alertes (type, message, budget_id, utilisateur_id, date_heure, vu) 
                VALUES (?, ?, ?, ?, NOW(), 0)
            ", [$type, $message, $budget_id, $_SESSION['user_id']]);
        } catch (Exception $e) {
            // Gérer l'erreur silencieusement
        }
    }
}