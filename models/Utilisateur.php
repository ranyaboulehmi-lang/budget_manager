<?php
class Utilisateur extends Model {
    protected $table = 'utilisateurs';
    
    public function findByEmail($email) {
        $stmt = Database::query("SELECT * FROM utilisateurs WHERE email = ?", [$email]);
        return $stmt->fetch();
    }
    
    public function seConnecter($email, $mdp) {
        $user = $this->findByEmail($email);
        
        // Vérifier si l'utilisateur existe
        if(!$user) {
            return "Email ou mot de passe incorrect";
        }
        
        // Vérifier le mot de passe
        if(!password_verify($mdp, $user->mot_de_passe)) {
            return "Email ou mot de passe incorrect";
        }
        
        // Vérifier le statut (doit être 'actif')
        if($user->statut != 'actif') {
            return "⛔ Votre compte n'a pas encore été validé par l'administrateur. Veuillez patienter.";
        }
        
        // Connexion réussie
        $_SESSION['user_id'] = $user->id;
        $_SESSION['user_nom'] = $user->nom . ' ' . ($user->prenom ?? '');
        $_SESSION['role'] = $user->role;
        
        return true;
    }
    
    public function seDeconnecter() {
        session_destroy();
    }
    
    public function getAllUsers() {
        return $this->findAll();
    }
}