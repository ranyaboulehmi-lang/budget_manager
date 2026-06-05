<?php
class CategoryController extends Controller {
    
    public function index() {
        $this->isLoggedIn();
        $userId = $_SESSION['user_id'];
        
        $categorieModel = new Categorie();
        $transactionModel = new Transaction();
        
        $categories = $categorieModel->getCategoriesWithDepenses($userId);
        
        $totalBudget = 0;
        $totalDepenses = 0;
        $categoriesActives = 0;
        
        foreach($categories as $cat) {
            $totalBudget += $cat->plafond;
            $totalDepenses += $cat->depenses;
            if($cat->depenses > 0) {
                $categoriesActives++;
            }
        }
        
        $pourcentageConsomme = $totalBudget > 0 ? round(($totalDepenses / $totalBudget) * 100, 1) : 0;
        
        // Créer un tableau des dépenses par catégorie pour la vue
        $depensesParCategorie = [];
        foreach($categories as $cat) {
            $depensesParCategorie[$cat->id] = $cat->depenses;
        }
        
        $this->view('categories/index', [
            'categories' => $categories,
            'totalCategories' => count($categories),
            'categoriesActives' => $categoriesActives,
            'budgetTotal' => $totalBudget,
            'depensesTotal' => $totalDepenses,
            'depensesParCategorie' => $depensesParCategorie,
            'pourcentageConsomme' => $pourcentageConsomme
        ], false);
    }
    
    public function create() {
        $this->isLoggedIn();
        $nom = $_POST['nom'] ?? '';
        $plafond = $_POST['plafond'] ?? 0;
        $type = $_POST['type'] ?? 'depense';
        
        if(empty($nom)) {
            $_SESSION['error'] = "Le nom de la catégorie est requis";
            $this->redirect('categories');
            return;
        }
        
        $categorie = new Categorie();
        $categorie->save([
            'nom' => $nom,
            'plafond' => $plafond,
            'type' => $type,
            'proprietaire_id' => $_SESSION['user_id']
        ]);
        
        $_SESSION['success'] = "Catégorie '$nom' créée avec succès !";
        $this->redirect('categories');
    }
    
    public function edit() {
        $this->isLoggedIn();
        $id = $_POST['id'] ?? 0;
        $nom = $_POST['nom'] ?? '';
        $plafond = $_POST['plafond'] ?? 0;
        
        $categorie = new Categorie();
        $categorie->save([
            'id' => $id,
            'nom' => $nom,
            'plafond' => $plafond
        ]);
        
        $_SESSION['success'] = "Catégorie modifiée avec succès !";
        $this->redirect('categories');
    }
    
    public function delete() {
        $this->isLoggedIn();
        $id = $_POST['id'] ?? 0;
        
        $categorie = new Categorie();
        $categorie->delete($id);
        
        $_SESSION['success'] = "Catégorie supprimée !";
        $this->redirect('categories');
    }
}