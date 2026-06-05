<?php
session_start();
require_once 'config/Database.php';

$email = 'admin@budget.com';
$password = 'admin123';
$hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

echo "<h3>Test direct du mot de passe :</h3>";
if(password_verify($password, $hash)) {
    echo "✅ Le hash correspond à 'admin123'<br>";
} else {
    echo "❌ Le hash ne correspond PAS à 'admin123'<br>";
}

echo "<hr>";

// Vérifier dans la base de données
$db = Database::getInstance()->getConnection();
$stmt = $db->prepare("SELECT * FROM utilisateurs WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_OBJ);

if($user) {
    echo "<h3>Utilisateur trouvé :</h3>";
    echo "ID: $user->id<br>";
    echo "Email: $user->email<br>";
    echo "Statut: $user->statut<br>";
    echo "Hash BDD: " . $user->mot_de_passe . "<br><br>";
    
    if(password_verify($password, $user->mot_de_passe)) {
        echo "✅ MOT DE PASSE VALIDE DANS LA BDD !<br>";
        
        // Tenter la connexion manuelle
        if($user->statut == 'actif') {
            $_SESSION['user_id'] = $user->id;
            $_SESSION['user_nom'] = $user->nom . ' ' . $user->prenom;
            $_SESSION['role'] = $user->role;
            echo "<br>✅ SESSION CRÉÉE AVEC SUCCÈS !<br>";
            echo "<a href='" . BASE_URL . "/dashboard'>Clique ici pour aller au tableau de bord →</a>";
        } else {
            echo "❌ Statut utilisateur = $user->statut (doit être 'actif')";
        }
    } else {
        echo "❌ MOT DE PASSE INVALIDE DANS LA BDD<br>";
        echo "Hash en BDD : " . $user->mot_de_passe . "<br>";
        echo "Hash attendu : $hash";
    }
} else {
    echo "❌ Utilisateur non trouvé";
}