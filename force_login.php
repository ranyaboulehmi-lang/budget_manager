<?php
session_start();
require_once 'config/Database.php';

// Forcer la connexion admin
$db = Database::getInstance()->getConnection();

// Mettre à jour le mot de passe avec le bon hash
$db->exec("UPDATE utilisateurs SET mot_de_passe = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', statut = 'actif' WHERE email = 'admin@budget.com'");

// S'assurer que le compte existe
$check = $db->query("SELECT * FROM comptes WHERE utilisateur_id = 1");
if($check->rowCount() == 0) {
    $db->exec("INSERT INTO comptes (utilisateur_id, statut_validation) VALUES (1, 'valide')");
}

// Récupérer l'utilisateur
$stmt = $db->prepare("SELECT * FROM utilisateurs WHERE email = ?");
$stmt->execute(['admin@budget.com']);
$user = $stmt->fetch(PDO::FETCH_OBJ);

if($user) {
    $_SESSION['user_id'] = $user->id;
    $_SESSION['user_nom'] = $user->nom . ' ' . $user->prenom;
    $_SESSION['role'] = $user->role;
    
    echo "<h2 style='color:green'>✅ CONNEXION FORCÉE RÉUSSIE !</h2>";
    echo "<p>Email : admin@budget.com</p>";
    echo "<p>Mot de passe : admin123</p>";
    echo "<p>Hash utilisé : " . $user->mot_de_passe . "</p>";
    echo "<hr>";
    echo "<a href='dashboard' style='background:blue;color:white;padding:10px;text-decoration:none;border-radius:5px;'>👉 ALLER AU TABLEAU DE BORD 👈</a>";
} else {
    echo "❌ Erreur : Admin non trouvé";
}