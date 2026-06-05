<?php
class AdminController extends Controller {
    
    public function users() {
        $this->isAdmin();
        $user = new Utilisateur();
        $users = $user->findAll();
        
        // Statistiques
        $db = Database::getInstance()->getConnection();
        
        $stmt = $db->query("SELECT COUNT(*) as total FROM utilisateurs");
        $totalUsers = $stmt->fetch()->total;
        
        $stmt = $db->query("SELECT COUNT(*) as total FROM utilisateurs WHERE role = 'admin'");
        $totalAdmins = $stmt->fetch()->total;
        
        $stmt = $db->query("SELECT COUNT(*) as total FROM utilisateurs WHERE statut = 'actif'");
        $totalActifs = $stmt->fetch()->total;
        
        $stmt = $db->query("SELECT COUNT(*) as total FROM utilisateurs WHERE statut = 'en_attente'");
        $totalAttente = $stmt->fetch()->total;
        
        $this->view('admin/users', [
            'users' => $users,
            'totalUsers' => $totalUsers,
            'totalAdmins' => $totalAdmins,
            'totalActifs' => $totalActifs,
            'totalAttente' => $totalAttente
        ], false);
    }
    
    public function validateUser() {
        $this->isAdmin();
        $id = $_POST['id'] ?? 0;
        
        $user = new Utilisateur();
        $user->save(['id' => $id, 'statut' => 'actif']);
        
        $_SESSION['success'] = "✅ Utilisateur validé avec succès !";
        $this->redirect('admin/users');
    }
    
    public function deleteUser() {
        $this->isAdmin();
        $id = $_POST['id'] ?? 0;
        
        if($id == $_SESSION['user_id']) {
            $_SESSION['error'] = "⛔ Vous ne pouvez pas supprimer votre propre compte !";
            $this->redirect('admin/users');
        }
        
        $user = new Utilisateur();
        $user->delete($id);
        
        $_SESSION['success'] = "🗑️ Utilisateur supprimé définitivement !";
        $this->redirect('admin/users');
    }
    
    public function promoteUser() {
        $this->isAdmin();
        $id = $_POST['id'] ?? 0;
        
        if($id == $_SESSION['user_id']) {
            $_SESSION['error'] = "⛔ Vous ne pouvez pas modifier votre propre rôle !";
            $this->redirect('admin/users');
        }
        
        $user = new Utilisateur();
        $user->save(['id' => $id, 'role' => 'admin']);
        
        $_SESSION['success'] = "👑 Utilisateur promu administrateur !";
        $this->redirect('admin/users');
    }
    
    public function demoteUser() {
        $this->isAdmin();
        $id = $_POST['id'] ?? 0;
        
        if($id == $_SESSION['user_id']) {
            $_SESSION['error'] = "⛔ Vous ne pouvez pas modifier votre propre rôle !";
            $this->redirect('admin/users');
        }
        
        $user = new Utilisateur();
        $user->save(['id' => $id, 'role' => 'user']);
        
        $_SESSION['success'] = "⬇️ Administrateur rétrogradé en simple utilisateur !";
        $this->redirect('admin/users');
    }
    
    // ========== STATISTIQUES GLOBALES ==========
    public function stats() {
        $this->isAdmin();
        $db = Database::getInstance()->getConnection();
        
        // Statistiques de base
        $stats = [];
        $stmt = $db->query("SELECT COUNT(*) as total FROM utilisateurs");
        $stats['totalUsers'] = $stmt->fetch()->total;
        
        $stmt = $db->query("SELECT COUNT(*) as total FROM utilisateurs WHERE role = 'admin'");
        $stats['totalAdmins'] = $stmt->fetch()->total;
        
        $stmt = $db->query("SELECT COUNT(*) as total FROM utilisateurs WHERE statut = 'actif'");
        $stats['totalActifs'] = $stmt->fetch()->total;
        
        $stmt = $db->query("SELECT COUNT(*) as total FROM utilisateurs WHERE statut = 'en_attente'");
        $stats['totalAttente'] = $stmt->fetch()->total;
        
        $stmt = $db->query("SELECT COUNT(*) as total FROM budgets");
        $stats['totalBudgets'] = $stmt->fetch()->total;
        
        $stmt = $db->query("SELECT COUNT(*) as total FROM transactions");
        $stats['totalTransactions'] = $stmt->fetch()->total;
        
        $stmt = $db->query("SELECT SUM(montant) as total FROM transactions WHERE type = 'revenu'");
        $stats['totalRevenus'] = $stmt->fetch()->total ?? 0;
        
        $stmt = $db->query("SELECT SUM(montant) as total FROM transactions WHERE type = 'depense'");
        $stats['totalDepenses'] = $stmt->fetch()->total ?? 0;
        
        // Derniers utilisateurs inscrits
        $stmt = $db->query("SELECT * FROM utilisateurs ORDER BY date_inscription DESC LIMIT 5");
        $recentUsers = $stmt->fetchAll();
        
        // Transactions par mois (pour le graphique)
        $stmt = $db->query("
            SELECT 
                DATE_FORMAT(date, '%b') as mois,
                SUM(CASE WHEN type = 'revenu' THEN montant ELSE 0 END) as revenus,
                SUM(CASE WHEN type = 'depense' THEN montant ELSE 0 END) as depenses
            FROM transactions
            GROUP BY DATE_FORMAT(date, '%Y-%m')
            ORDER BY date DESC
            LIMIT 6
        ");
        $results = $stmt->fetchAll();
        $results = array_reverse($results);
        
        $transactionsMois = [
            'labels' => [],
            'revenus' => [],
            'depenses' => []
        ];
        foreach($results as $row) {
            $transactionsMois['labels'][] = $row->mois;
            $transactionsMois['revenus'][] = (float)$row->revenus;
            $transactionsMois['depenses'][] = (float)$row->depenses;
        }
        
        $this->view('admin/stats', [
            'stats' => $stats,
            'recentUsers' => $recentUsers,
            'transactionsMois' => $transactionsMois
        ], false);
    }
    
    // ========== PROFIL ADMIN ==========
    public function profil() {
        $this->isAdmin();
        $userId = $_SESSION['user_id'];
        
        $userModel = new Utilisateur();
        $admin = $userModel->find($userId);
        
        $this->view('admin/profil', [
            'admin' => $admin
        ], false);
    }
    
    public function updateProfil() {
        $this->isAdmin();
        $userId = $_SESSION['user_id'];
        
        $nom = $_POST['nom'] ?? '';
        $email = $_POST['email'] ?? '';
        
        $userModel = new Utilisateur();
        $userModel->save([
            'id' => $userId,
            'nom' => $nom,
            'email' => $email
        ]);
        
        $_SESSION['user_nom'] = $nom;
        $_SESSION['success'] = "✅ Profil mis à jour avec succès !";
        $this->redirect('admin/profil');
    }
    
    public function changePassword() {
        $this->isAdmin();
        $data = json_decode(file_get_contents('php://input'), true);
        $newPassword = $data['password'] ?? '';
        
        if(strlen($newPassword) < 4) {
            echo json_encode(['success' => false, 'message' => 'Le mot de passe doit contenir au moins 4 caractères']);
            return;
        }
        
        $userId = $_SESSION['user_id'];
        $userModel = new Utilisateur();
        $userModel->save([
            'id' => $userId,
            'mot_de_passe' => password_hash($newPassword, PASSWORD_DEFAULT)
        ]);
        
        echo json_encode(['success' => true]);
    }
}