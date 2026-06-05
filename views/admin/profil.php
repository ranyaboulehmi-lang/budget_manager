<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SuiviBudget - Mon Profil Admin</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Arial, sans-serif;
}

body {
    background: #020b22;
    color: white;
    display: flex;
}

.sidebar {
    width: 260px;
    height: 100vh;
    background: #07111f;
    border-right: 1px solid rgba(255,255,255,.08);
    padding: 25px 20px;
    position: fixed;
    top: 0;
    left: 0;
    overflow-y: auto;
}

.logo {
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 40px;
    background: linear-gradient(135deg, #fff, #60a5fa);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.menu { list-style: none; }
.menu li {
    padding: 12px 14px;
    border-radius: 10px;
    margin-bottom: 5px;
    cursor: pointer;
    color: #a8b3cf;
    transition: 0.3s;
    display: flex;
    align-items: center;
    gap: 12px;
}
.menu li i { width: 22px; }
.menu li:hover, .menu li.active { background: #132238; color: white; }
.menu a { text-decoration: none; color: inherit; display: flex; align-items: center; gap: 12px; width: 100%; }

.main-content {
    flex: 1;
    margin-left: 260px;
    padding: 25px 35px;
}

.page-header {
    margin-bottom: 30px;
}
.page-header h1 { font-size: 28px; }
.page-header p { color: #9ca3af; margin-top: 5px; }

.card {
    background: #101d3a;
    border-radius: 20px;
    padding: 25px;
    max-width: 500px;
}
.card h3 {
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    padding-bottom: 15px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

.info-grid {
    display: grid;
    grid-template-columns: 120px 1fr;
    gap: 15px;
    margin-bottom: 20px;
}
.info-label { color: #9ca3af; }
.info-value { font-weight: 500; }

.btn-primary {
    background: #2563eb;
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 12px;
    cursor: pointer;
    transition: 0.3s;
}
.btn-primary:hover { background: #1d4ed8; transform: translateY(-2px); }

.btn-danger {
    background: #ef4444;
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 12px;
    cursor: pointer;
    transition: 0.3s;
}
.btn-danger:hover { background: #dc2626; }

.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.8);
    z-index: 1000;
    justify-content: center;
    align-items: center;
}
.modal-content {
    background: #101d3a;
    border-radius: 20px;
    padding: 30px;
    width: 450px;
}
.modal-content input {
    background: #141f31;
    border: none;
    padding: 12px;
    border-radius: 12px;
    color: white;
    width: 100%;
    margin-top: 5px;
}

.alert-success {
    background: rgba(34,197,94,0.2);
    border: 1px solid #22c55e;
    border-radius: 10px;
    padding: 12px;
    margin-bottom: 20px;
    color: #22c55e;
}

@media (max-width: 1000px) {
    .sidebar { width: 80px; padding: 20px 10px; }
    .sidebar .logo { font-size: 0; }
    .sidebar .logo::before { content: "💰"; font-size: 24px; }
    .menu li span { display: none; }
    .main-content { margin-left: 80px; }
}
</style>
</head>
<body>

<div class="sidebar">
    <div class="logo">💰 SuiviBudget</div>
    <ul class="menu">
        <li><a href="<?= BASE_URL ?>/admin/users"><i class="fa fa-users"></i> <span>Gestion utilisateurs</span></a></li>
        <li><a href="<?= BASE_URL ?>/admin/stats"><i class="fa fa-chart-pie"></i> <span>Statistiques globales</span></a></li>
        <li class="active"><a href="<?= BASE_URL ?>/admin/profil"><i class="fa fa-user"></i> <span>Mon Profil</span></a></li>
        <li><a href="<?= BASE_URL ?>/auth/logout"><i class="fa fa-sign-out-alt"></i> <span>Déconnexion</span></a></li>
    </ul>
</div>

<div class="main-content">
    <div class="page-header">
        <h1>Mon Profil Administrateur</h1>
        <p>Gérez vos informations personnelles</p>
    </div>

    <?php if(isset($_SESSION['success'])): ?>
        <div class="alert-success">
            <?= $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <h3><i class="fa fa-user-shield"></i> Informations</h3>
        <div class="info-grid">
            <div class="info-label">Nom complet</div>
            <div class="info-value"><?= htmlspecialchars($admin->nom . ' ' . ($admin->prenom ?? '')) ?></div>
            
            <div class="info-label">Email</div>
            <div class="info-value"><?= htmlspecialchars($admin->email) ?></div>
            
            <div class="info-label">Rôle</div>
            <div class="info-value"><span style="background:#2563eb; padding:4px 12px; border-radius:20px;">Administrateur</span></div>
            
            <div class="info-label">Membre depuis</div>
            <div class="info-value"><?= date('d/m/Y', strtotime($admin->date_inscription)) ?></div>
        </div>
        
        <button class="btn-primary" onclick="document.getElementById('modalEditProfil').style.display='flex'">
            <i class="fa fa-edit"></i> Modifier mon profil
        </button>
        <button class="btn-danger" style="margin-left:10px;" onclick="changePassword()">
            <i class="fa fa-key"></i> Changer mot de passe
        </button>
    </div>
</div>

<!-- Modal Modifier Profil -->
<div id="modalEditProfil" class="modal">
    <div class="modal-content">
        <h3 style="margin-bottom:20px;">✏️ Modifier mon profil</h3>
        <form method="POST" action="<?= BASE_URL ?>/admin/update_profil">
            <div style="margin-bottom:15px;">
                <label>Nom complet</label>
                <input type="text" name="nom" value="<?= htmlspecialchars($admin->nom . ' ' . ($admin->prenom ?? '')) ?>" required>
            </div>
            <div style="margin-bottom:15px;">
                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($admin->email) ?>" required>
            </div>
            <div style="display:flex; gap:15px; margin-top:20px;">
                <button type="submit" class="btn-primary" style="flex:1;">Enregistrer</button>
                <button type="button" class="btn-danger" style="flex:1;" onclick="document.getElementById('modalEditProfil').style.display='none'">Annuler</button>
            </div>
        </form>
    </div>
</div>

<script>
function changePassword() {
    let newPassword = prompt("Entrez votre nouveau mot de passe (minimum 4 caractères):");
    if(newPassword && newPassword.length >= 4) {
        let confirmPassword = prompt("Confirmez votre nouveau mot de passe:");
        if(newPassword === confirmPassword) {
            fetch('<?= BASE_URL ?>/admin/change_password', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ password: newPassword })
            }).then(response => response.json()).then(data => {
                if(data.success) {
                    alert("Mot de passe modifié avec succès !");
                } else {
                    alert("Erreur: " + data.message);
                }
            });
        } else {
            alert("Les mots de passe ne correspondent pas !");
        }
    } else if(newPassword) {
        alert("Le mot de passe doit contenir au moins 4 caractères !");
    }
}
</script>

</body>
</html>