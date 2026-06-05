<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SuiviBudget - Gestion des Utilisateurs</title>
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
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    flex-wrap: wrap;
    gap: 15px;
}
.page-header h1 { font-size: 28px; }
.page-header p { color: #9ca3af; margin-top: 5px; }

.btn-primary {
    background: #2563eb;
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 12px;
    cursor: pointer;
    transition: 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.btn-primary:hover { background: #1d4ed8; transform: translateY(-2px); }

.btn-secondary {
    background: #475569;
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 12px;
    cursor: pointer;
    transition: 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.btn-secondary:hover { background: #334155; transform: translateY(-2px); }

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: #101d3a;
    border-radius: 20px;
    padding: 20px;
    text-align: center;
}
.stat-card h4 { color: #9ca3af; font-size: 14px; margin-bottom: 10px; }
.stat-card .value { font-size: 32px; font-weight: 700; }
.stat-card .sub { color: #6b7280; font-size: 12px; margin-top: 5px; }

.table-container {
    background: #101d3a;
    border-radius: 20px;
    padding: 20px;
    overflow-x: auto;
}
table {
    width: 100%;
    border-collapse: collapse;
}
th {
    text-align: left;
    padding: 15px;
    color: #9ca3af;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}
td {
    padding: 15px;
    border-bottom: 1px solid rgba(255,255,255,0.05);
}
.badge-admin { background: #2563eb; padding: 4px 12px; border-radius: 20px; font-size: 12px; display: inline-block; }
.badge-user { background: #6b7280; padding: 4px 12px; border-radius: 20px; font-size: 12px; display: inline-block; }
.badge-actif { background: #22c55e; padding: 4px 12px; border-radius: 20px; font-size: 12px; display: inline-block; }
.badge-attente { background: #f59e0b; padding: 4px 12px; border-radius: 20px; font-size: 12px; display: inline-block; }

.action-btn {
    background: none;
    border: none;
    cursor: pointer;
    padding: 6px 12px;
    border-radius: 8px;
    margin: 0 3px;
    font-size: 12px;
    transition: 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.action-validate { background: #22c55e; color: white; }
.action-validate:hover { background: #16a34a; }
.action-delete { background: #ef4444; color: white; }
.action-delete:hover { background: #dc2626; }
.action-promote { background: #8b5cf6; color: white; }
.action-promote:hover { background: #7c3aed; }

.alert-success {
    background: rgba(34,197,94,0.2);
    border: 1px solid #22c55e;
    border-radius: 10px;
    padding: 12px;
    margin-bottom: 20px;
    color: #22c55e;
}
.alert-error {
    background: rgba(239,68,68,0.2);
    border: 1px solid #ef4444;
    border-radius: 10px;
    padding: 12px;
    margin-bottom: 20px;
    color: #ef4444;
}

@media (max-width: 1000px) {
    .stats-grid { grid-template-columns: repeat(2, 1fr); }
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
        <li class="active"><a href="<?= BASE_URL ?>/admin/users"><i class="fa fa-users"></i> <span>Gestion utilisateurs</span></a></li>
        <li><a href="<?= BASE_URL ?>/admin/stats"><i class="fa fa-chart-pie"></i> <span>Statistiques globales</span></a></li>
        <li><a href="<?= BASE_URL ?>/admin/profil"><i class="fa fa-user"></i> <span>Mon Profil</span></a></li>
        <li><a href="<?= BASE_URL ?>/auth/logout"><i class="fa fa-sign-out-alt"></i> <span>Déconnexion</span></a></li>
    </ul>
</div>

<div class="main-content">
    <div class="page-header">
        <div>
            <h1>Gestion des Utilisateurs</h1>
            <p>Gérez les comptes utilisateurs de l'application</p>
        </div>
        <a href="<?= BASE_URL ?>/dashboard" class="btn-secondary">
            <i class="fa fa-arrow-left"></i> Retour au tableau de bord
        </a>
    </div>

    <?php if(isset($_SESSION['success'])): ?>
        <div class="alert-success">✅ <?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert-error">⚠️ <?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <!-- Statistiques -->
    <div class="stats-grid">
        <div class="stat-card">
            <h4>👥 Total Utilisateurs</h4>
            <div class="value"><?= $totalUsers ?? 0 ?></div>
        </div>
        <div class="stat-card">
            <h4>👑 Administrateurs</h4>
            <div class="value"><?= $totalAdmins ?? 0 ?></div>
        </div>
        <div class="stat-card">
            <h4>✅ Comptes actifs</h4>
            <div class="value"><?= $totalActifs ?? 0 ?></div>
        </div>
        <div class="stat-card">
            <h4>⏳ En attente</h4>
            <div class="value"><?= $totalAttente ?? 0 ?></div>
        </div>
    </div>

    <!-- Tableau des utilisateurs -->
    <div class="table-container">
         <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Statut</th>
                    <th>Date d'inscription</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($users as $user): ?>
                <tr>
                    <td><?= $user->id ?></td>
                    <td><?= htmlspecialchars($user->nom . ' ' . ($user->prenom ?? '')) ?></td>
                    <td><?= htmlspecialchars($user->email) ?></td>
                    <td>
                        <?php if($user->role == 'admin'): ?>
                            <span class="badge-admin">👑 Admin</span>
                        <?php else: ?>
                            <span class="badge-user">👤 User</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($user->statut == 'actif'): ?>
                            <span class="badge-actif">✅ Actif</span>
                        <?php else: ?>
                            <span class="badge-attente">⏳ En attente</span>
                        <?php endif; ?>
                    </td>
                    <td><?= date('d/m/Y', strtotime($user->date_inscription)) ?></td>
                    <td>
                        <?php if($user->statut != 'actif'): ?>
                        <form method="POST" action="<?= BASE_URL ?>/admin/validate" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $user->id ?>">
                            <button type="submit" class="action-btn action-validate" title="Valider">✅ Valider</button>
                        </form>
                        <?php endif; ?>
                        
                        <?php if($user->id != $_SESSION['user_id']): ?>
                        <form method="POST" action="<?= BASE_URL ?>/admin/delete" style="display:inline;" onsubmit="return confirm('Supprimer cet utilisateur ?')">
                            <input type="hidden" name="id" value="<?= $user->id ?>">
                            <button type="submit" class="action-btn action-delete" title="Supprimer">🗑️ Supprimer</button>
                        </form>
                        <?php endif; ?>
                        
                        <?php if($user->id != $_SESSION['user_id']): ?>
                            <?php if($user->role == 'admin'): ?>
                            <form method="POST" action="<?= BASE_URL ?>/admin/demote" style="display:inline;" onsubmit="return confirm('Rétrograder cet administrateur ?')">
                                <input type="hidden" name="id" value="<?= $user->id ?>">
                                <button type="submit" class="action-btn action-promote" title="Rétrograder">⬇️ Rétrograder</button>
                            </form>
                            <?php else: ?>
                            <form method="POST" action="<?= BASE_URL ?>/admin/promote" style="display:inline;" onsubmit="return confirm('Promouvoir cet utilisateur ?')">
                                <input type="hidden" name="id" value="<?= $user->id ?>">
                                <button type="submit" class="action-btn action-promote" title="Promouvoir">⬆️ Promouvoir</button>
                            </form>
                            <?php endif; ?>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
         </table>
    </div>
</div>

</body>
</html>