<?php
class BudgetPartageController extends Controller {
    
    public function index() {
        $this->isLoggedIn();
        $userId = $_SESSION['user_id'];
        
        $budgetPartage = new BudgetPartage();
        $budgets = $budgetPartage->getBudgetsPartages($userId);
        
        $budgetsPartages = [];
        foreach($budgets as $budget) {
            // Membres du budget
            $membres = $budgetPartage->getMembres($budget->id);
            $membresById = [];
            foreach($membres as $m) {
                $membresById[$m->id] = $m;
            }
            
            // Apports par membre
            $apports = [];
            $stmt = Database::query("
                SELECT utilisateur_id, SUM(montant) as total 
                FROM transactions 
                WHERE budget_id = ? AND type = 'revenu'
                GROUP BY utilisateur_id
            ", [$budget->id]);
            while($row = $stmt->fetch()) {
                $apports[$row->utilisateur_id] = $row->total;
            }
            
            // Activité récente
            $stmt = Database::query("
                SELECT t.*, u.nom 
                FROM transactions t
                JOIN utilisateurs u ON t.utilisateur_id = u.id
                WHERE t.budget_id = ?
                ORDER BY t.date DESC
                LIMIT 5
            ", [$budget->id]);
            $recentActivity = [];
            while($row = $stmt->fetch()) {
                $recentActivity[] = [
                    'message' => $row->nom . " a " . ($row->type == 'revenu' ? "ajouté" : "dépensé"),
                    'description' => $row->description,
                    'montant' => $row->montant,
                    'type' => $row->type,
                    'date' => date('d/m/Y', strtotime($row->date)),
                    'icon' => $row->type == 'revenu' ? 'arrow-up' : 'shopping-cart'
                ];
            }
            
            // Solde total
            $stmt = Database::query("SELECT SUM(montant) as total FROM transactions WHERE budget_id = ?", [$budget->id]);
            $soldeTotal = $stmt->fetch()->total ?? 0;
            
            $budgetsPartages[] = [
                'id' => $budget->id,
                'nom' => $budget->nom,
                'solde_total' => $soldeTotal,
                'plafond' => $budget->plafond_global ?? 0,  // ← CORRECTION ICI
                'code' => $budget->code_invitation ?? '',
                'membres' => $membres,
                'membresById' => $membresById,
                'apports' => $apports,
                'recent_activity' => $recentActivity
            ];
        }
        
        $this->view('budget_partage/index', ['budgetsPartages' => $budgetsPartages], false);
    }
    
    public function create() {
        $this->isLoggedIn();
        $nom = $_POST['nom'] ?? '';
        $plafond = $_POST['plafond'] ?? 0;
        $periode = $_POST['periode'] ?? 'Mensuel';
        
        if(empty($nom) || $plafond <= 0) {
            $_SESSION['error'] = "Veuillez remplir tous les champs correctement";
            $this->redirect('budget_partage');
            return;
        }
        
        $code = strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));
        
        $budget = new Budget();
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
        
        $_SESSION['success'] = "✅ Budget partagé '$nom' créé ! Code d'invitation: $code";
        $this->redirect('budget_partage');
    }
    
    public function rejoindre() {
        $this->isLoggedIn();
        $code = $_POST['code_invitation'] ?? '';
        
        if(empty($code)) {
            $_SESSION['error'] = "Veuillez entrer un code d'invitation";
            $this->redirect('budget_partage');
            return;
        }
        
        $stmt = Database::query("SELECT budget_id FROM budgets_partages WHERE code_invitation = ?", [$code]);
        $result = $stmt->fetch();
        
        if($result) {
            $check = Database::query("SELECT * FROM membres WHERE utilisateur_id = ? AND budget_id = ?", [$_SESSION['user_id'], $result->budget_id]);
            if(!$check->fetch()) {
                Database::query("INSERT INTO membres (utilisateur_id, budget_id, role) VALUES (?, ?, 'membre')", [$_SESSION['user_id'], $result->budget_id]);
                $_SESSION['success'] = "✅ Vous avez rejoint le budget partagé avec succès !";
            } else {
                $_SESSION['error'] = "Vous êtes déjà membre de ce budget";
            }
        } else {
            $_SESSION['error'] = "❌ Code d'invitation invalide";
        }
        
        $this->redirect('budget_partage');
    }
    
    public function addContribution() {
        $this->isLoggedIn();
        $budget_id = $_POST['budget_id'] ?? 0;
        $montant = $_POST['montant'] ?? 0;
        $message = $_POST['message'] ?? 'Apport';
        
        if($budget_id <= 0 || $montant <= 0) {
            $_SESSION['error'] = "Veuillez remplir tous les champs correctement";
            $this->redirect('budget_partage');
            return;
        }
        
        $transaction = new Transaction();
        $transaction->save([
            'montant' => $montant,
            'description' => $message,
            'type' => 'revenu',
            'budget_id' => $budget_id,
            'utilisateur_id' => $_SESSION['user_id'],
            'date' => date('Y-m-d')
        ]);
        
        // Mettre à jour le solde du budget
        $budget = new Budget();
        $budget->updateSolde($budget_id, $montant, 'revenu');
        
        $_SESSION['success'] = "✅ Apport de " . number_format($montant, 3) . " DT ajouté !";
        $this->redirect('budget_partage');
    }
}