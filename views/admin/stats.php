<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SuiviBudget - Statistiques Globales</title>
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

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: #101d3a;
    border-radius: 20px;
    padding: 25px;
    text-align: center;
    transition: 0.3s;
}
.stat-card:hover { transform: translateY(-3px); background: #162857; }
.stat-card h4 { color: #9ca3af; font-size: 14px; margin-bottom: 10px; }
.stat-card .value { font-size: 36px; font-weight: 700; margin-bottom: 5px; }
.stat-card .sub { color: #6b7280; font-size: 12px; }

.charts-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 30px;
}

.chart-card {
    background: #101d3a;
    border-radius: 20px;
    padding: 20px;
}
.chart-card h3 { margin-bottom: 20px; font-size: 18px; display: flex; align-items: center; gap: 10px; }

.recent-list {
    background: #101d3a;
    border-radius: 20px;
    padding: 20px;
}
.recent-list h3 { margin-bottom: 20px; font-size: 18px; display: flex; align-items: center; gap: 10px; }
.recent-list table {
    width: 100%;
    border-collapse: collapse;
}
.recent-list th {
    text-align: left;
    padding: 12px;
    color: #9ca3af;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}
.recent-list td {
    padding: 12px;
    border-bottom: 1px solid rgba(255,255,255,0.05);
}
.badge-active { background: #22c55e; padding: 4px 10px; border-radius: 20px; font-size: 11px; }
.badge-waiting { background: #f59e0b; padding: 4px 10px; border-radius: 20px; font-size: 11px; }

@media (max-width: 1000px) {
    .stats-grid { grid-template-columns: repeat(2, 1fr); }
    .charts-container { grid-template-columns: 1fr; }
    .sidebar { width: 80px; padding: 20px 10px; }
    .sidebar .logo { font-size: 0; }
    .sidebar .logo::before { content: "💰"; font-size: 24px; }
    .menu li span { display: none; }
    .main-content { margin-left: 80px; }
}
</style>
</head>
<body>

<!-- ========== MENU ADMIN ========== -->
<div class="sidebar">
    <div class="logo">💰 SuiviBudget</div>
    <ul class="menu">
        <li><a href="<?= BASE_URL ?>/admin/users"><i class="fa fa-users"></i> <span>Gestion utilisateurs</span></a></li>
        <li class="active"><a href="<?= BASE_URL ?>/admin/stats"><i class="fa fa-chart-pie"></i> <span>Statistiques globales</span></a></li>
        <li><a href="<?= BASE_URL ?>/admin/profil"><i class="fa fa-user"></i> <span>Mon Profil</span></a></li>
        <li><a href="<?= BASE_URL ?>/auth/logout"><i class="fa fa-sign-out-alt"></i> <span>Déconnexion</span></a></li>
    </ul>
</div>

<div class="main-content">
    <div class="page-header">
        <h1>📊 Statistiques Globales</h1>
        <p>Vue d'ensemble de l'application</p>
    </div>

    <!-- Cartes statistiques -->
    <div class="stats-grid">
        <div class="stat-card">
            <h4>👥 Total Utilisateurs</h4>
            <div class="value"><?= $stats['totalUsers'] ?? 0 ?></div>
            <div class="sub">Comptes créés</div>
        </div>
        <div class="stat-card">
            <h4>✅ Comptes Validés</h4>
            <div class="value"><?= $stats['totalActifs'] ?? 0 ?></div>
            <div class="sub">Comptes actifs</div>
        </div>
        <div class="stat-card">
            <h4>⏳ En Attente</h4>
            <div class="value"><?= $stats['totalAttente'] ?? 0 ?></div>
            <div class="sub">Validation requise</div>
        </div>
        <div class="stat-card">
            <h4>👑 Administrateurs</h4>
            <div class="value"><?= $stats['totalAdmins'] ?? 0 ?></div>
            <div class="sub">Droits admin</div>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h4>💰 Budgets</h4>
            <div class="value"><?= $stats['totalBudgets'] ?? 0 ?></div>
            <div class="sub">Budgets créés</div>
        </div>
        <div class="stat-card">
            <h4>💸 Transactions</h4>
            <div class="value"><?= $stats['totalTransactions'] ?? 0 ?></div>
            <div class="sub">Transactions enregistrées</div>
        </div>
        <div class="stat-card">
            <h4>📈 Revenus Totaux</h4>
            <div class="value"><?= number_format($stats['totalRevenus'] ?? 0, 3) ?> DT</div>
            <div class="sub">Tous utilisateurs</div>
        </div>
        <div class="stat-card">
            <h4>📉 Dépenses Totales</h4>
            <div class="value"><?= number_format($stats['totalDepenses'] ?? 0, 3) ?> DT</div>
            <div class="sub">Tous utilisateurs</div>
        </div>
    </div>

    <!-- Graphiques -->
    <div class="charts-container">
        <div class="chart-card">
            <h3><i class="fa fa-chart-pie"></i> Répartition des Utilisateurs</h3>
            <canvas id="usersChart" height="200"></canvas>
        </div>
        <div class="chart-card">
            <h3><i class="fa fa-chart-line"></i> Évolution des Transactions</h3>
            <canvas id="transactionsChart" height="200"></canvas>
        </div>
    </div>

    <!-- Derniers utilisateurs inscrits -->
    <div class="recent-list">
        <h3><i class="fa fa-user-plus"></i> Derniers utilisateurs inscrits</h3>
        <table>
            <thead>
                <tr><th>Nom</th><th>Email</th><th>Rôle</th><th>Statut</th><th>Date</th></tr>
            </thead>
            <tbody>
                <?php if(empty($recentUsers)): ?>
                <tr><td colspan="5" style="text-align:center;">Aucun utilisateur</td></tr>
                <?php else: ?>
                <?php foreach($recentUsers as $u): ?>
                <tr>
                    <td><?= htmlspecialchars($u->nom) ?></td>
                    <td><?= htmlspecialchars($u->email) ?></td>
                    <td><?= $u->role == 'admin' ? 'Admin' : 'User' ?></td>
                    <td><span class="<?= $u->statut == 'actif' ? 'badge-active' : 'badge-waiting' ?>"><?= $u->statut == 'actif' ? 'Actif' : 'En attente' ?></span></td>
                    <td><?= date('d/m/Y', strtotime($u->date_inscription)) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Graphique des utilisateurs
const ctx1 = document.getElementById('usersChart').getContext('2d');
new Chart(ctx1, {
    type: 'doughnut',
    data: {
        labels: ['Comptes Actifs', 'En Attente', 'Administrateurs'],
        datasets: [{
            data: [<?= $stats['totalActifs'] ?? 0 ?>, <?= $stats['totalAttente'] ?? 0 ?>, <?= $stats['totalAdmins'] ?? 0 ?>],
            backgroundColor: ['#22c55e', '#f59e0b', '#2563eb'],
            borderWidth: 0
        }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom', labels: { color: 'white' } } } }
});

// Graphique des transactions par mois
const ctx2 = document.getElementById('transactionsChart').getContext('2d');
new Chart(ctx2, {
    type: 'bar',
    data: {
        labels: <?= json_encode($transactionsMois['labels'] ?? []) ?>,
        datasets: [
            {
                label: 'Revenus',
                data: <?= json_encode($transactionsMois['revenus'] ?? []) ?>,
                backgroundColor: '#22c55e',
                borderRadius: 8
            },
            {
                label: 'Dépenses',
                data: <?= json_encode($transactionsMois['depenses'] ?? []) ?>,
                backgroundColor: '#ef4444',
                borderRadius: 8
            }
        ]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'top', labels: { color: 'white' } } },
        scales: { y: { ticks: { color: '#94a3b8' }, grid: { color: 'rgba(255,255,255,0.1)' } }, x: { ticks: { color: '#94a3b8' }, grid: { display: false } } }
    }
});
</script>

</body>
</html>