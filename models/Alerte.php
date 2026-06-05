<?php
class Alerte extends Model {
    protected $table = 'alertes';
    
    public function getNonLues($utilisateur_id) {
        $stmt = Database::query("SELECT * FROM alertes WHERE utilisateur_id = ? AND vu = 0 ORDER BY date_heure DESC", [$utilisateur_id]);
        return $stmt->fetchAll();
    }
}