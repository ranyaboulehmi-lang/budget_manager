<?php
class ProfilController extends Controller {
    
    public function index() {
        $this->isLoggedIn();
        $userId = $_SESSION['user_id'];
        
        $userModel = new Utilisateur();
        $user = $userModel->find($userId);
        
        if(!$user) {
            $this->redirect('dashboard');
            return;
        }
        
        // Statistiques
        $transactionModel = new Transaction();
        $totalRevenus = $transactionModel->getTotalRevenu($userId);
        $totalDepenses = $transactionModel->getTotalDepense($userId);
        $soldeNet = $totalRevenus - $totalDepenses;
        
        $budgetModel = new Budget();
        $nbBudgets = $budgetModel->countBudgetsActifs($userId);
        
        $stmt = Database::query("SELECT COUNT(*) as total FROM transactions WHERE utilisateur_id = ?", [$userId]);
        $result = $stmt->fetch();
        $nbTransactions = $result ? $result->total : 0;
        
        $epargneMensuelle = $totalRevenus > 0 ? round(($soldeNet / $totalRevenus) * 100, 1) : 0;
        
        $alertBudget = $_SESSION['alert_budget'] ?? true;
        $alertFacture = $_SESSION['alert_facture'] ?? false;
        
        $this->view('profil/index', [
            'user' => $user,
            'totalRevenus' => $totalRevenus,
            'totalDepenses' => $totalDepenses,
            'soldeNet' => $soldeNet,
            'nbBudgets' => $nbBudgets,
            'nbTransactions' => $nbTransactions,
            'epargneMensuelle' => $epargneMensuelle,
            'alertBudget' => $alertBudget,
            'alertFacture' => $alertFacture
        ], false);
    }
    
    public function update() {
        $this->isLoggedIn();
        $userId = $_SESSION['user_id'];
        
        $nomComplet = $_POST['nom'] ?? '';
        $email = $_POST['email'] ?? '';
        $telephone = $_POST['telephone'] ?? '';
        $pays = $_POST['pays'] ?? 'Tunisie';
        
        // Séparer nom et prénom si nécessaire
        $parts = explode(' ', $nomComplet, 2);
        $nom = $parts[0];
        $prenom = $parts[1] ?? '';
        
        $userModel = new Utilisateur();
        $userModel->save([
            'id' => $userId,
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'telephone' => $telephone,
            'pays' => $pays
        ]);
        
        $_SESSION['user_nom'] = $nomComplet;
        $_SESSION['success'] = "Profil mis à jour avec succès !";
        $this->redirect('profil');
    }
    
    public function changePassword() {
        $this->isLoggedIn();
        $userId = $_SESSION['user_id'];
        
        $current = $_POST['current_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        
        if($new !== $confirm) {
            $_SESSION['error'] = "Les nouveaux mots de passe ne correspondent pas";
            $this->redirect('profil');
            return;
        }
        
        if(strlen($new) < 4) {
            $_SESSION['error'] = "Le mot de passe doit contenir au moins 4 caractères";
            $this->redirect('profil');
            return;
        }
        
        $userModel = new Utilisateur();
        $user = $userModel->find($userId);
        
        if(!password_verify($current, $user->mot_de_passe)) {
            $_SESSION['error'] = "Mot de passe actuel incorrect";
            $this->redirect('profil');
            return;
        }
        
        $userModel->save([
            'id' => $userId,
            'mot_de_passe' => password_hash($new, PASSWORD_DEFAULT)
        ]);
        
        $_SESSION['success'] = "Mot de passe modifié avec succès !";
        $this->redirect('profil');
    }
    
    public function toggleAlert() {
        $this->isLoggedIn();
        $data = json_decode(file_get_contents('php://input'), true);
        $type = $data['type'] ?? '';
        $enabled = $data['enabled'] ?? false;
        
        $_SESSION['alert_' . $type] = $enabled;
        echo json_encode(['success' => true]);
    }
    
    public function deleteAccount() {
        $this->isLoggedIn();
        $userId = $_SESSION['user_id'];
        
        Database::query("DELETE FROM transactions WHERE utilisateur_id = ?", [$userId]);
        Database::query("DELETE FROM budgets WHERE proprietaire_id = ?", [$userId]);
        Database::query("DELETE FROM categories WHERE proprietaire_id = ?", [$userId]);
        Database::query("DELETE FROM membres WHERE utilisateur_id = ?", [$userId]);
        Database::query("DELETE FROM comptes WHERE utilisateur_id = ?", [$userId]);
        Database::query("DELETE FROM utilisateurs WHERE id = ?", [$userId]);
        
        session_destroy();
        header('Location: ' . BASE_URL . '/home');
        exit;
    }
}