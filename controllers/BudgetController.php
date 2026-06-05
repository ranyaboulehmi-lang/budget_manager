<?php
class BudgetController extends Controller {
    
    public function list() {
        $this->isLoggedIn();
        $userId = $_SESSION['user_id'];
        
        $budgetModel = new Budget();
        $transactionModel = new Transaction();
        
        // Utiliser la bonne méthode
        $budgets = $budgetModel->getBudgetWithDepenses($userId);
        
        $totalBudgete = 0;
        $totalDepense = 0;
        foreach($budgets as $b) {
            $totalBudgete += $b->plafond_global;
            $totalDepense += $b->depenses;
        }
        $resteADepenser = $totalBudgete - $totalDepense;
        $pourcentageConsomme = $totalBudgete > 0 ? ($totalDepense / $totalBudgete) * 100 : 0;
        
        // Compter les alertes
        $nbAlertes = 0;
        foreach($budgets as $b) {
            $pourcentage = $b->plafond_global > 0 ? ($b->depenses / $b->plafond_global) * 100 : 0;
            if($pourcentage >= 80) $nbAlertes++;
        }
        
        // Récupérer les alertes détaillées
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
        
        // Récupérer les catégories pour l'affichage
        $categories = $transactionModel->getDepensesParCategorie($userId);
        
        $this->view('budget/index', [
            'budgets' => $budgets,
            'totalBudgete' => $totalBudgete,
            'totalDepense' => $totalDepense,
            'resteADepenser' => max(0, $resteADepenser),
            'nbBudgets' => count($budgets),
            'pourcentageConsomme' => round($pourcentageConsomme, 1),
            'nbAlertes' => $nbAlertes,
            'alertesListe' => $alertesListe,
            'categories' => $categories,
            'budgetsPartages' => [] // À remplir plus tard
        ], false);
    }
    
    public function create() {
        $this->isLoggedIn();
        $nom = $_POST['nom'] ?? '';
        $plafond = $_POST['plafond'] ?? 0;
        $periode = $_POST['periode'] ?? 'Mensuel';
        $type = $_POST['type'] ?? 'individuel';
        
        $budget = new Budget();
        
        if($type == 'partage') {
            $code = strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));
            
            $budget_id = $budget->save([
                'nom' => $nom,
                'plafond_global' => $plafond,
                'periode' => $periode,
                'type' => 'partage',
                'proprietaire_id' => $_SESSION['user_id'],
                'solde' => 0,
                'date_debut' => date('Y-m-d'),
                'date_fin' => date('Y-m-d', strtotime('+1 month'))
            ]);
            
            Database::query("INSERT INTO budgets_partages (budget_id, code_invitation) VALUES (?, ?)", [$budget_id, $code]);
            Database::query("INSERT INTO membres (utilisateur_id, budget_id, role) VALUES (?, ?, 'proprietaire')", [$_SESSION['user_id'], $budget_id]);
            
            $_SESSION['success'] = "Budget partagé '$nom' créé ! Code: $code";
        } else {
            $budget->save([
                'nom' => $nom,
                'plafond_global' => $plafond,
                'periode' => $periode,
                'type' => 'individuel',
                'proprietaire_id' => $_SESSION['user_id'],
                'solde' => 0,
                'date_debut' => date('Y-m-d'),
                'date_fin' => date('Y-m-d', strtotime('+1 month'))
            ]);
            $_SESSION['success'] = "Budget '$nom' créé avec succès !";
        }
        
        $this->redirect('budget/list');
    }
    
    public function rejoindre() {
        $this->isLoggedIn();
        $code = $_POST['code_invitation'] ?? '';
        
        $stmt = Database::query("SELECT budget_id FROM budgets_partages WHERE code_invitation = ?", [$code]);
        $result = $stmt->fetch();
        
        if($result) {
            $check = Database::query("SELECT * FROM membres WHERE utilisateur_id = ? AND budget_id = ?", [$_SESSION['user_id'], $result->budget_id]);
            if(!$check->fetch()) {
                Database::query("INSERT INTO membres (utilisateur_id, budget_id, role) VALUES (?, ?, 'membre')", [$_SESSION['user_id'], $result->budget_id]);
                $_SESSION['success'] = "Vous avez rejoint le budget partagé !";
            } else {
                $_SESSION['error'] = "Vous êtes déjà membre de ce budget";
            }
        } else {
            $_SESSION['error'] = "Code d'invitation invalide";
        }
        
        $this->redirect('budget/list');
    }
    
    public function show($id) {
        $this->isLoggedIn();
        $budgetModel = new Budget();
        $transactionModel = new Transaction();
        
        $budget = $budgetModel->find($id);
        $transactions = $transactionModel->getTransactionsByBudget($id);
        $totalDepense = $transactionModel->getTotalDepenseByBudget($id);
        
        $this->view('budget/show', [
            'budget' => $budget,
            'transactions' => $transactions,
            'totalDepense' => $totalDepense
        ], false);
    }
}