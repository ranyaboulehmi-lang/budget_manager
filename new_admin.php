<?php
require_once 'config/Database.php';

// Choisis ton mot de passe ici (change-le si tu veux)
$mon_mot_de_passe = 'admin123';

// Générer un nouveau hash
$nouveau_hash = password_hash($mon_mot_de_passe, PASSWORD_DEFAULT);

echo "=== CRÉATION D'UN NOUVEL ADMIN ===<br>";
echo "Mot de passe choisi : <strong>$mon_mot_de_passe</strong><br>";
echo "Hash généré : <br><code>$nouveau_hash</code><br><br>";

try {
    $db = Database::getInstance()->getConnection();
    
    // Supprimer l'ancien admin et ses dépendances
    $db->exec("SET FOREIGN_KEY_CHECKS = 0");
    $db->exec("DELETE FROM alertes WHERE utilisateur_id = 1");
    $db->exec("DELETE FROM notifications WHERE destinataire_id = 1");
    $db->exec("DELETE FROM transactions WHERE utilisateur_id = 1");
    $db->exec("DELETE FROM plafonds_categories WHERE budget_id IN (SELECT id FROM budgets WHERE proprietaire_id = 1)");
    $db->exec("DELETE FROM membres WHERE utilisateur_id = 1");
    $db->exec("DELETE FROM budgets_partages WHERE budget_id IN (SELECT id FROM budgets WHERE proprietaire_id = 1)");
    $db->exec("DELETE FROM budgets WHERE proprietaire_id = 1");
    $db->exec("DELETE FROM categories WHERE proprietaire_id = 1");
    $db->exec("DELETE FROM comptes WHERE utilisateur_id = 1");
    $db->exec("DELETE FROM utilisateurs WHERE id = 1");
    
    // Créer le nouvel admin
    $stmt = $db->prepare("INSERT INTO utilisateurs (id, nom, prenom, email, mot_de_passe, role, statut) VALUES (1, 'Admin', 'System', 'admin@budget.com', ?, 'admin', 'actif')");
    $stmt->execute([$nouveau_hash]);
    
    // Ajouter le compte validé
    $db->exec("INSERT INTO comptes (utilisateur_id, statut_validation) VALUES (1, 'valide')");
    
    $db->exec("SET FOREIGN_KEY_CHECKS = 1");
    
    echo "<h2 style='color:green'>✅ NOUVEL ADMIN CRÉÉ AVEC SUCCÈS !</h2>";
    echo "<hr>";
    echo "<h3>🔐 IDENTIFIANTS DE CONNEXION :</h3>";
    echo "<ul>";
    echo "<li><strong>Email :</strong> admin@budget.com</li>";
    echo "<li><strong>Mot de passe :</strong> " . $mon_mot_de_passe . "</li>";
    echo "</ul>";
    echo "<hr>";
    echo "<a href='auth/login' style='background:green;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;'>👉 ALLER À LA PAGE DE CONNEXION 👈</a>";
    
} catch(Exception $e) {
    echo "❌ Erreur : " . $e->getMessage();
}
?>