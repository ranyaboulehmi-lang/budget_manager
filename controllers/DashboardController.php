<?php
class DashboardController extends Controller {
    
    public function index() {
        $this->isLoggedIn();
        $userId = $_SESSION['user_id'];
        
        // Modèles
        $transactionModel = new Transaction();
        $budgetModel = new Budget();
        
        // Revenus et dépenses
        $totalRevenus = $transactionModel->getTotalRevenu($userId);
        $totalDepenses = $transactionModel->getTotalDepense($userId);
        $soldeDisponible = $totalRevenus - $totalDepenses;
        
        // Budgets
        $totalBudgete = $budgetModel->getTotalBudgete($userId);
        $nbBudgets = $budgetModel->countBudgetsActifs($userId);
        
        // Alertes (compteur)
        $budgets = $budgetModel->findByUser($userId);
        $nbAlertes = 0;
        foreach($budgets as $b) {
            $depensesBudget = $transactionModel->getTotalDepenseByBudget($b->id);
            $pourcentage = $b->plafond_global > 0 ? ($depensesBudget / $b->plafond_global) * 100 : 0;
            if($pourcentage >= 80) $nbAlertes++;
        }
        
        // ========== RÉCUPÉRER LES ALERTES NON LUES ==========
        $alertesListe = [];
        $stmt = Database::query("
            SELECT a.*, b.nom as budget_nom 
            FROM alertes a
            JOIN budgets b ON a.budget_id = b.id
            WHERE a.utilisateur_id = ? AND a.vu = 0
            ORDER BY a.date_heure DESC
        ", [$userId]);
        
        while($row = $stmt->fetch()) {
            $alertesListe[] = [
                'id' => $row->id,
                'budget_nom' => $row->budget_nom,
                'message' => $row->message,
                'type' => $row->type,
                'date_heure' => $row->date_heure
            ];
        }
        
        // Dernières transactions
        $recentTransactions = $transactionModel->getRecentTransactions($userId, 5);
        
        // Dépenses par catégorie
        $depensesParCategorie = $transactionModel->getDepensesParCategorie($userId);
        
        // Calculer le total des dépenses par catégorie
        $totalDepensesCategorie = 0;
        foreach($depensesParCategorie as $cat) {
            $totalDepensesCategorie += $cat->total;
        }
        
        // Dépenses par mois
        $depensesParMois = $transactionModel->getDepensesParMois($userId, 6);
        
        // Passer toutes les variables à la vue
        $this->view('dashboard/index', [
            'totalRevenus' => $totalRevenus,
            'totalDepenses' => $totalDepenses,
            'soldeDisponible' => $soldeDisponible,
            'totalBudgete' => $totalBudgete,
            'nbBudgets' => $nbBudgets,
            'nbAlertes' => $nbAlertes,
            'recentTransactions' => $recentTransactions,
            'depensesParCategorie' => $depensesParCategorie,
            'totalDepensesCategorie' => $totalDepensesCategorie,
            'depensesParMois' => $depensesParMois,
            'userName' => $_SESSION['user_nom'] ?? 'Utilisateur',
            'alertesListe' => $alertesListe  // ← AJOUT DE LA VARIABLE ALERTES
        ], false);
    }
}