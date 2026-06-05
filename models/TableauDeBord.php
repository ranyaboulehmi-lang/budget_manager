<?php
class TableauDeBord {
    public $totalRevenus;
    public $totalDepenses;
    public $soldeDisponible;
    public $ptConsomme;
    public $utilisateur;
    
    public function calculerSolde($budget_id) {
        $transaction = new Transaction();
        $this->totalRevenus = $transaction->getTotalByType($budget_id, 'revenu');
        $this->totalDepenses = $transaction->getTotalByType($budget_id, 'depense');
        $this->soldeDisponible = $this->totalRevenus - $this->totalDepenses;
        return $this->soldeDisponible;
    }
    
    public function voirRepartitionCateg($budget_id) {
        $stmt = Database::query("
            SELECT c.nom, SUM(t.montant) as total
            FROM transactions t
            JOIN categories c ON t.categorie_id = c.id
            WHERE t.budget_id = ? AND t.type = 'depense'
            GROUP BY c.id
        ", [$budget_id]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
    
    public function voirEvolutionTemps($budget_id) {
        $stmt = Database::query("
            SELECT DATE_FORMAT(date, '%Y-%m') as mois, 
                   SUM(CASE WHEN type = 'revenu' THEN montant ELSE 0 END) as revenus,
                   SUM(CASE WHEN type = 'depense' THEN montant ELSE 0 END) as depenses
            FROM transactions
            WHERE budget_id = ?
            GROUP BY DATE_FORMAT(date, '%Y-%m')
            ORDER BY mois DESC
            LIMIT 6
        ", [$budget_id]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
    
    public function voirPourcentageConso($budget_id) {
        $budget = new Budget();
        $b = $budget->find($budget_id);
        if($b && $b->plafond_global > 0) {
            $this->ptConsomme = ($b->solde / $b->plafond_global) * 100;
        } else {
            $this->ptConsomme = 0;
        }
        return $this->ptConsomme;
    }
    
    public function voirTotauxRevDep($budget_id) {
        return [
            'revenus' => $this->totalRevenus,
            'depenses' => $this->totalDepenses,
            'solde' => $this->soldeDisponible
        ];
    }
}