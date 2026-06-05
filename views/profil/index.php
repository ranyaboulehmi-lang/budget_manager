<?php 
$current_url = $_GET['url'] ?? ''; 
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SuiviBudget - Mon Profil</title>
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

.page-header { margin-bottom: 30px; }
.page-header h1 { font-size: 28px; }
.page-header p { color: #9ca3af; margin-top: 5px; }

.profile-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 25px;
}

.card {
    background: #101d3a;
    border-radius: 20px;
    padding: 25px;
    margin-bottom: 25px;
}
.card h3 {
    margin-bottom: 20px;
    font-size: 18px;
    display: flex;
    align-items: center;
    gap: 10px;
    padding-bottom: 15px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

.info-grid {
    display: grid;
    grid-template-columns: 140px 1fr;
    gap: 15px;
}
.info-label { color: #9ca3af; font-size: 14px; }
.info-value { font-weight: 500; }
.info-value.positive { color: #22c55e; }
.info-value.negative { color: #ef4444; }

.btn-edit {
    background: #2563eb;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 10px;
    cursor: pointer;
    margin-top: 20px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: 0.3s;
}
.btn-edit:hover { background: #1d4ed8; transform: translateY(-2px); }

.btn-danger {
    background: #ef4444;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 10px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: 0.3s;
}
.btn-danger:hover { background: #dc2626; transform: translateY(-2px); }

.btn-outline {
    background: transparent;
    border: 1px solid #2563eb;
    color: #60a5fa;
    padding: 10px 20px;
    border-radius: 10px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: 0.3s;
    margin-top: 10px;
}
.btn-outline:hover { background: #2563eb; color: white; }

.alert-box {
    background: rgba(37,99,235,0.1);
    border-left: 3px solid #2563eb;
    padding: 15px;
    border-radius: 10px;
    margin-top: 15px;
}
.alert-box p { color: #9ca3af; font-size: 13px; line-height: 1.5; }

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
.modal-content input, .modal-content select {
    background: #141f31;
    border: none;
    padding: 12px;
    border-radius: 12px;
    color: white;
    width: 100%;
    margin-top: 5px;
}

@media (max-width: 1000px) {
    .profile-container { grid-template-columns: 1fr; }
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
        <li><a href="<?= BASE_URL ?>/dashboard"><i class="fa fa-chart-line"></i> <span>Tableau de bord</span></a></li>
        <li><a href="<?= BASE_URL ?>/transactions"><i class="fa fa-money-bill"></i> <span>Transactions</span></a></li>
        <li><a href="<?= BASE_URL ?>/budget/list"><i class="fa fa-wallet"></i> <span>Budgets</span></a></li>
        <li><a href="<?= BASE_URL ?>/categories"><i class="fa fa-tags"></i> <span>Catégories</span></a></li>
        <li><a href="<?= BASE_URL ?>/budget_partage"><i class="fa fa-users"></i> <span>Budget Partagé</span></a></li>
        <li class="active"><a href="<?= BASE_URL ?>/profil"><i class="fa fa-user"></i> <span>Profil</span></a></li>
        <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
        <li><a href="<?= BASE_URL ?>/admin/users"><i class="fa fa-cog"></i> <span>Administration</span></a></li>
        <?php endif; ?>
        <li><a href="<?= BASE_URL ?>/auth/logout"><i class="fa fa-sign-out-alt"></i> <span>Déconnexion</span></a></li>
    </ul>
</div>

<div class="main-content">
    <div class="page-header">
        <h1>Mon Profil</h1>
        <p>Gérez vos informations personnelles et vos préférences</p>
    </div>

    <div class="profile-container">
        <!-- Colonne gauche -->
        <div>
            <div class="card">
                <h3><i class="fa fa-user-circle"></i> Informations Personnelles</h3>
                <div class="info-grid">
                    <div class="info-label">Nom complet</div>
                    <div class="info-value"><?= htmlspecialchars($user->nom . ' ' . ($user->prenom ?? '')) ?></div>
                    
                    <div class="info-label">Membre depuis</div>
                    <div class="info-value"><?= date('d/m/Y', strtotime($user->date_inscription)) ?></div>
                    
                    <div class="info-label">Adresse e-mail</div>
                    <div class="info-value"><?= htmlspecialchars($user->email) ?></div>
                    
                    <div class="info-label">Téléphone</div>
                    <div class="info-value"><?= htmlspecialchars($user->telephone ?? 'Non renseigné') ?></div>
                    
                    <div class="info-label">Pays / Région</div>
                    <div class="info-value"><?= htmlspecialchars($user->pays ?? 'Tunisie') ?></div>
                    
                    <div class="info-label">Épargne Mensuelle</div>
                    <div class="info-value positive">+<?= $epargneMensuelle ?>%</div>
                </div>
                <button class="btn-edit" onclick="document.getElementById('modalEditProfil').style.display='flex'">
                    <i class="fa fa-edit"></i> Modifier le profil
                </button>
            </div>

            <div class="card">
                <h3><i class="fa fa-chart-line"></i> Statistiques Financières</h3>
                <div class="info-grid">
                    <div class="info-label">Total Revenus</div>
                    <div class="info-value positive"><?= number_format($totalRevenus, 3) ?> DT</div>
                    
                    <div class="info-label">Total Dépenses</div>
                    <div class="info-value negative"><?= number_format($totalDepenses, 3) ?> DT</div>
                    
                    <div class="info-label">Solde Net</div>
                    <div class="info-value <?= $soldeNet >= 0 ? 'positive' : 'negative' ?>"><?= number_format($soldeNet, 3) ?> DT</div>
                    
                    <div class="info-label">Budgets actifs</div>
                    <div class="info-value"><?= $nbBudgets ?></div>
                    
                    <div class="info-label">Transactions</div>
                    <div class="info-value"><?= $nbTransactions ?></div>
                </div>
            </div>
        </div>

        <!-- Colonne droite -->
        <div>
            <div class="card">
                <h3><i class="fa fa-lock"></i> Sécurité</h3>
                <button class="btn-outline" onclick="document.getElementById('modalChangePassword').style.display='flex'">
                    <i class="fa fa-key"></i> Changer le mot de passe
                </button>
                <div class="alert-box">
                    <p><i class="fa fa-shield-alt"></i> Double authentification active pour une sécurité maximale de vos données.</p>
                    <button class="btn-outline" style="margin-top:10px; padding:8px 16px;" onclick="alert('Vérification des accès')">
                        <i class="fa fa-check-circle"></i> Vérifier les accès
                    </button>
                </div>
            </div>

            <div class="card">
                <h3><i class="fa fa-bell"></i> Notifications</h3>
                <div style="margin-bottom:15px;">
                    <label style="display:flex; align-items:center; gap:10px; cursor:pointer;">
                        <input type="checkbox" id="alertBudget" <?= $alertBudget ? 'checked' : '' ?> onchange="toggleAlert('budget')">
                        <span>Alertes de dépassement de budget</span>
                    </label>
                </div>
                <div style="margin-bottom:15px;">
                    <label style="display:flex; align-items:center; gap:10px; cursor:pointer;">
                        <input type="checkbox" id="alertFacture" <?= $alertFacture ? 'checked' : '' ?> onchange="toggleAlert('facture')">
                        <span>Alertes de factures configurées</span>
                    </label>
                </div>
                <button class="btn-outline" onclick="alert('Modifier les alertes')">
                    <i class="fa fa-sliders-h"></i> Modifier les alertes
                </button>
            </div>

            <div class="card">
                <h3><i class="fa fa-trash-alt"></i> Zone Dangereuse</h3>
                <button class="btn-danger" onclick="deleteAccount()">
                    <i class="fa fa-exclamation-triangle"></i> Supprimer mon compte
                </button>
                <div class="alert-box" style="border-left-color:#ef4444;">
                    <p style="color:#ef4444;">⚠️ Cette action est irréversible. Toutes vos données seront supprimées.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Modifier Profil -->
<div id="modalEditProfil" class="modal">
    <div class="modal-content">
        <h3 style="margin-bottom:20px;">✏️ Modifier le profil</h3>
        <form method="POST" action="<?= BASE_URL ?>/profil/update">
            <div style="margin-bottom:15px;">
                <label>Nom complet</label>
                <input type="text" name="nom" value="<?= htmlspecialchars($user->nom . ' ' . ($user->prenom ?? '')) ?>" required>
            </div>
            <div style="margin-bottom:15px;">
                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($user->email) ?>" required>
            </div>
            <div style="margin-bottom:15px;">
                <label>Téléphone</label>
                <input type="text" name="telephone" value="<?= htmlspecialchars($user->telephone ?? '') ?>" placeholder="+216 XX XXX XXX">
            </div>
            <div style="margin-bottom:15px;">
                <label>Pays</label>
                <input type="text" name="pays" value="<?= htmlspecialchars($user->pays ?? 'Tunisie') ?>">
            </div>
            <div style="display:flex; gap:15px; margin-top:20px;">
                <button type="submit" class="btn-edit" style="flex:1;">Enregistrer</button>
                <button type="button" class="btn-danger" style="flex:1;" onclick="document.getElementById('modalEditProfil').style.display='none'">Annuler</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Changer Mot de Passe -->
<div id="modalChangePassword" class="modal">
    <div class="modal-content">
        <h3 style="margin-bottom:20px;">🔑 Changer le mot de passe</h3>
        <form method="POST" action="<?= BASE_URL ?>/profil/changepassword">
            <div style="margin-bottom:15px;">
                <label>Mot de passe actuel</label>
                <input type="password" name="current_password" required>
            </div>
            <div style="margin-bottom:15px;">
                <label>Nouveau mot de passe</label>
                <input type="password" name="new_password" required>
            </div>
            <div style="margin-bottom:15px;">
                <label>Confirmer le mot de passe</label>
                <input type="password" name="confirm_password" required>
            </div>
            <div style="display:flex; gap:15px; margin-top:20px;">
                <button type="submit" class="btn-edit" style="flex:1;">Changer</button>
                <button type="button" class="btn-danger" style="flex:1;" onclick="document.getElementById('modalChangePassword').style.display='none'">Annuler</button>
            </div>
        </form>
    </div>
</div>

<script>
function toggleAlert(type) {
    let checked = document.getElementById('alert' + type.charAt(0).toUpperCase() + type.slice(1)).checked;
    fetch('<?= BASE_URL ?>/profil/toggle_alert', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ type: type, enabled: checked })
    });
}

function deleteAccount() {
    if(confirm('⚠️ ATTENTION : Cette action est irréversible. Voulez-vous vraiment supprimer votre compte ?')) {
        if(confirm('Dernière confirmation : Toutes vos données seront perdues. Confirmer ?')) {
            window.location.href = '<?= BASE_URL ?>/profil/delete_account';
        }
    }
}
</script>

</body>
</html>