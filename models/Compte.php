<?php
class Compte extends Model {
    protected $table = 'comptes';
    
    public function findByUtilisateur($utilisateur_id) {
        $stmt = Database::query("SELECT * FROM comptes WHERE utilisateur_id = ?", [$utilisateur_id]);
        return $stmt->fetch();
    }
    
    public function findByToken($token) {
        $stmt = Database::query("SELECT * FROM comptes WHERE email_token = ?", [$token]);
        return $stmt->fetch();
    }
    
    public function valider($utilisateur_id) {
        $compte = $this->findByUtilisateur($utilisateur_id);
        if($compte) {
            $this->save(['id' => $compte->id, 'statut_validation' => 'valide']);
            return true;
        }
        return false;
    }
    
    public function envoyerConfirmation($utilisateur_id, $email) {
        $token = bin2hex(random_bytes(50));
        $compte = $this->findByUtilisateur($utilisateur_id);
        if($compte) {
            $this->save(['id' => $compte->id, 'email_token' => $token]);
        } else {
            $this->save(['utilisateur_id' => $utilisateur_id, 'email_token' => $token]);
        }
        return $token;
    }
}