<?php
class AuthController extends Controller {
    
    public function loginForm() {
        $this->view('auth/login');
    }
    
    public function login() {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        
        $user = new Utilisateur();
        if($user->seConnecter($email, $password)) {
            $this->redirect('dashboard');
        } else {
            $_SESSION['error'] = "Email ou mot de passe incorrect";
            $this->redirect('auth/login');
        }
    }
    
    public function registerForm() {
        $this->view('auth/register');
    }
    
    public function register() {
        $nom = $_POST['nom'] ?? '';
        $prenom = $_POST['prenom'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        // Vérifier que les mots de passe correspondent
        if($password !== $confirm_password) {
            $_SESSION['error'] = "Les mots de passe ne correspondent pas";
            $this->redirect('auth/register');
        }
        
        // Vérifier la longueur du mot de passe
        if(strlen($password) < 4) {
            $_SESSION['error'] = "Le mot de passe doit contenir au moins 4 caractères";
            $this->redirect('auth/register');
        }
        
        $user = new Utilisateur();
        $existing = $user->findByEmail($email);
        
        if($existing) {
            $_SESSION['error'] = "Cet email est déjà utilisé";
            $this->redirect('auth/register');
        }
        
        // ========== IMPORTANT : statut = 'en_attente' ==========
        $user_id = $user->save([
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'mot_de_passe' => password_hash($password, PASSWORD_DEFAULT),
            'statut' => 'en_attente',  // ← MODIFIÉ : en attente de validation
            'role' => 'user',
            'date_inscription' => date('Y-m-d H:i:s')
        ]);
        
        $_SESSION['success'] = "✅ Inscription réussie ! Votre compte est en attente de validation par un administrateur.";
        $this->redirect('auth/login');
    }
    
    public function logout() {
        session_destroy();
        $this->redirect('auth/login');
    }
}