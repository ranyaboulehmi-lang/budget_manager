<?php
class TransactionController extends Controller {
    
    public function index() {
        $this->isLoggedIn();
        $userId = $_SESSION['user_id'];
        
        // Paramètres de filtrage et pagination
        $filter = $_GET['filter'] ?? 'all';
        $page = (int)($_GET['page'] ?? 1);
        $limit = 10;
        $offset = ($page - 1) * $limit;
        
        // Construire la requête WHERE
        $where = "t.utilisateur_id = ?";
        $params = [$userId];
        if($filter == 'revenu') {
            $where .= " AND t.type = 'revenu'";
        } elseif($filter == 'depense') {
            $where .= " AND t.type = 'depense'";
        }
        
        // Récupérer les transactions avec pagination
        $stmt = Database::query("
            SELECT t.*, c.nom as categorie_nom 
            FROM transactions t
            LEFT JOIN categories c ON t.categorie_id = c.id
            WHERE $where
            ORDER BY t.date DESC
            LIMIT $limit OFFSET $offset
        ", $params);
        $transactions = $stmt->fetchAll();
        
        // Compter le total pour la pagination
        $stmt = Database::query("SELECT COUNT(*) as total FROM transactions t WHERE $where", $params);
        $total = $stmt->fetch()->total;
        $totalPages = ceil($total / $limit);
        
        // Statistiques
        $stmt = Database::query("SELECT SUM(montant) as total FROM transactions WHERE utilisateur_id = ? AND type = 'revenu'", [$userId]);
        $totalRevenus = $stmt->fetch()->total ?? 0;
        
        $stmt = Database::query("SELECT SUM(montant) as total FROM transactions WHERE utilisateur_id = ? AND type = 'depense'", [$userId]);
        $totalDepenses = $stmt->fetch()->total ?? 0;
        $soldeNet = $totalRevenus - $totalDepenses;
        
        // Catégories et budgets pour le formulaire
        $categorieModel = new Categorie();
        $categories = $categorieModel->findByUser($userId);
        
        $budgetModel = new Budget();
        $budgets = $budgetModel->findByUser($userId);
        
        $this->view('transactions/index', [
            'transactions' => $transactions,
            'totalRevenus' => $totalRevenus,
            'totalDepenses' => $totalDepenses,
            'soldeNet' => $soldeNet,
            'filter' => $filter,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'categories' => $categories,
            'budgets' => $budgets
        ], false);
    }
    
    public function add() {
        $this->isLoggedIn();
        $userId = $_SESSION['user_id'];
        
        $montant = $_POST['montant'] ?? 0;
        $type = $_POST['type'] ?? 'depense';
        $description = $_POST['description'] ?? '';
        $categorie_id = $_POST['categorie_id'] ?? null;
        $budget_id = $_POST['budget_id'] ?? null;
        $date = $_POST['date'] ?? date('Y-m-d');
        
        if($montant <= 0) {
            $_SESSION['error'] = "Le montant doit être supérieur à 0";
            $this->redirect('transactions');
            return;
        }
        
        $transaction = new Transaction();
        $transaction->save([
            'montant' => $montant,
            'type' => $type,
            'description' => $description,
            'categorie_id' => $categorie_id ?: null,
            'budget_id' => $budget_id ?: null,
            'utilisateur_id' => $userId,
            'date' => $date
        ]);
        
        // Mettre à jour le solde du budget si un budget est sélectionné
        if($budget_id && $budget_id > 0) {
            $budget = new Budget();
            if(method_exists($budget, 'updateSolde')) {
                $budget->updateSolde($budget_id, $montant, $type);
            } else {
                $currentBudget = $budget->find($budget_id);
                if($currentBudget) {
                    $nouveauSolde = $currentBudget->solde + ($type == 'revenu' ? $montant : -$montant);
                    $budget->save(['id' => $budget_id, 'solde' => $nouveauSolde]);
                }
            }
        }
        
        $_SESSION['success'] = "Transaction ajoutée avec succès !";
        $this->redirect('transactions');
    }
    
    public function delete() {
        $this->isLoggedIn();
        $id = $_POST['id'] ?? 0;
        
        $transaction = new Transaction();
        $t = $transaction->find($id);
        
        if($t) {
            if($t->budget_id) {
                $budget = new Budget();
                if(method_exists($budget, 'updateSolde')) {
                    $budget->updateSolde($t->budget_id, $t->montant, $t->type == 'revenu' ? 'depense' : 'revenu');
                } else {
                    $currentBudget = $budget->find($t->budget_id);
                    if($currentBudget) {
                        $nouveauSolde = $currentBudget->solde + ($t->type == 'revenu' ? -$t->montant : $t->montant);
                        $budget->save(['id' => $t->budget_id, 'solde' => $nouveauSolde]);
                    }
                }
            }
            $transaction->delete($id);
        }
        
        $_SESSION['success'] = "Transaction supprimée !";
        $this->redirect('transactions');
    }
}