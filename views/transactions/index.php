<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SuiviBudget - Transactions</title>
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
    display: flex;
    align-items: center;
    gap: 8px;
    transition: 0.3s;
}
.btn-primary:hover { background: #1d4ed8; transform: translateY(-2px); }
.btn-outline {
    background: transparent;
    border: 1px solid #2563eb;
    color: #60a5fa;
}
.btn-outline:hover { background: #2563eb; color: white; }

/* Stats Cards */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}
.stat-card {
    background: #101d3a;
    border-radius: 20px;
    padding: 20px;
    transition: 0.3s;
}
.stat-card:hover { transform: translateY(-3px); background: #162857; }
.stat-card h4 { color: #9ca3af; font-size: 14px; margin-bottom: 10px; }
.stat-card .value { font-size: 32px; font-weight: 700; }
.stat-card .sub { color: #6b7280; font-size: 12px; margin-top: 5px; }
.stat-card .positive { color: #22c55e; }
.stat-card .negative { color: #ef4444; }

/* Filters */
.filters-bar {
    display: flex;
    gap: 15px;
    margin-bottom: 25px;
    flex-wrap: wrap;
}
.filter-btn {
    background: #141f31;
    border: none;
    padding: 10px 20px;
    border-radius: 30px;
    color: #a8b3cf;
    cursor: pointer;
    transition: 0.3s;
}
.filter-btn.active, .filter-btn:hover { background: #2563eb; color: white; }

/* Table */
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
    font-weight: 500;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}
td {
    padding: 15px;
    border-bottom: 1px solid rgba(255,255,255,0.05);
}
.transaction-positive { color: #22c55e; font-weight: 600; }
.transaction-negative { color: #ef4444; font-weight: 600; }

.badge-category {
    background: #1e293b;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    display: inline-block;
}
.action-btn {
    background: none;
    border: none;
    color: #6b7280;
    cursor: pointer;
    margin: 0 5px;
    font-size: 16px;
}
.action-btn:hover { color: #ef4444; }

.pagination {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-top: 20px;
}
.page-btn {
    background: #141f31;
    border: none;
    padding: 8px 15px;
    border-radius: 8px;
    color: white;
    cursor: pointer;
}
.page-btn.active { background: #2563eb; }
.page-btn:hover { background: #1d4ed8; }

/* Modal */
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
    width: 500px;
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
    .stats-grid { grid-template-columns: 1fr; }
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
        <li class="active"><a href="<?= BASE_URL ?>/transactions"><i class="fa fa-money-bill"></i> <span>Transactions</span></a></li>
        <li><a href="<?= BASE_URL ?>/budget/list"><i class="fa fa-wallet"></i> <span>Budgets</span></a></li>
        <li><a href="<?= BASE_URL ?>/categories"><i class="fa fa-tags"></i> <span>Catégories</span></a></li>
        <li><a href="<?= BASE_URL ?>/budget_partage"><i class="fa fa-users"></i> <span>Budget Partagé</span></a></li>
        <li><a href="#"><i class="fa fa-user"></i> <span>Profil</span></a></li>
        <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
        <li><a href="<?= BASE_URL ?>/admin/users"><i class="fa fa-cog"></i> <span>Administration</span></a></li>
        <?php endif; ?>
        <li><a href="<?= BASE_URL ?>/auth/logout"><i class="fa fa-sign-out-alt"></i> <span>Déconnexion</span></a></li>
    </ul>
</div>

<div class="main-content">
    <div class="page-header">
        <div>
            <h1>Transactions</h1>
            <p>Gérez toutes vos transactions financières</p>
        </div>
        <button class="btn-primary" onclick="document.getElementById('modalAddTransaction').style.display='flex'">
            <i class="fa fa-plus"></i> Nouvelle Transaction
        </button>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <h4>💰 TOTAL ENTREES</h4>
            <div class="value positive"><?= number_format($totalRevenus, 3) ?> DT</div>
            <div class="sub">Tous revenus confondus</div>
        </div>
        <div class="stat-card">
            <h4>📉 TOTAL DÉPENSES</h4>
            <div class="value negative"><?= number_format($totalDepenses, 3) ?> DT</div>
            <div class="sub">Toutes dépenses confondues</div>
        </div>
        <div class="stat-card">
            <h4>⚖️ SOLDE NET</h4>
            <div class="value <?= $soldeNet >= 0 ? 'positive' : 'negative' ?>"><?= number_format($soldeNet, 3) ?> DT</div>
            <div class="sub">Entrées - Dépenses</div>
        </div>
    </div>

    <!-- Filters -->
    <div class="filters-bar">
        <button class="filter-btn <?= $filter == 'all' ? 'active' : '' ?>" onclick="window.location.href='?filter=all'">Toutes</button>
        <button class="filter-btn <?= $filter == 'revenu' ? 'active' : '' ?>" onclick="window.location.href='?filter=revenu'">Revenus</button>
        <button class="filter-btn <?= $filter == 'depense' ? 'active' : '' ?>" onclick="window.location.href='?filter=depense'">Dépenses</button>
        <button class="filter-btn" onclick="document.getElementById('modalAddTransaction').style.display='flex'">+ Nouvelle</button>
    </div>

    <!-- Transactions Table -->
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Description</th>
                    <th>Catégorie</th>
                    <th>Utilisateur</th>
                    <th>Montant</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($transactions)): ?>
                    <tr>
                        <td colspan="6" style="text-align:center; padding:40px;">Aucune transaction trouvée</td>
                    </tr>
                <?php else: ?>
                    <?php foreach($transactions as $t): ?>
                    <tr>
                        <td><?= date('d M Y', strtotime($t->date)) ?></td>
                        <td><?= htmlspecialchars($t->description ?? 'Transaction') ?></td>
                        <td><span class="badge-category"><?= htmlspecialchars($t->categorie ?? 'Non catégorisé') ?></span></td>
                        <td><?= htmlspecialchars($t->utilisateur_nom ?? $_SESSION['user_nom']) ?></td>
                        <td class="<?= $t->type == 'revenu' ? 'transaction-positive' : 'transaction-negative' ?>">
                            <?= $t->type == 'revenu' ? '+' : '-' ?> <?= number_format($t->montant, 3) ?> DT
                        </td>
                        <td>
                            <button class="action-btn" onclick="deleteTransaction(<?= $t->id ?>)" title="Supprimer"><i class="fa fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if($totalPages > 1): ?>
    <div class="pagination">
        <?php for($i = 1; $i <= $totalPages; $i++): ?>
            <button class="page-btn <?= $i == $currentPage ? 'active' : '' ?>" onclick="window.location.href='?page=<?= $i ?>&filter=<?= $filter ?>'"><?= $i ?></button>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
</div>

<!-- Modal Ajouter Transaction -->
<div id="modalAddTransaction" class="modal">
    <div class="modal-content">
        <h3 style="margin-bottom:20px;">➕ Nouvelle Transaction</h3>
        <form method="POST" action="<?= BASE_URL ?>/transaction/add">
            <div style="margin-bottom:15px;">
                <label>Type</label>
                <select name="type" required>
                    <option value="depense">Dépense</option>
                    <option value="revenu">Revenu</option>
                </select>
            </div>
            <div style="margin-bottom:15px;">
                <label>Montant (DT)</label>
                <input type="number" name="montant" step="0.001" required>
            </div>
            <div style="margin-bottom:15px;">
                <label>Description</label>
                <input type="text" name="description" placeholder="Ex: Courses, Salaire...">
            </div>
            <div style="margin-bottom:15px;">
                <label>Catégorie</label>
                <select name="categorie_id">
                    <option value="">Sélectionner une catégorie</option>
                    <?php foreach($categories as $cat): ?>
                    <option value="<?= $cat->id ?>"><?= htmlspecialchars($cat->nom) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="margin-bottom:15px;">
                <label>Budget</label>
                <select name="budget_id">
                    <option value="">Sélectionner un budget</option>
                    <?php foreach($budgets as $b): ?>
                    <option value="<?= $b->id ?>"><?= htmlspecialchars($b->nom) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="margin-bottom:15px;">
                <label>Date</label>
                <input type="date" name="date" value="<?= date('Y-m-d') ?>">
            </div>
            <div style="display:flex; gap:15px; margin-top:20px;">
                <button type="submit" class="btn-primary" style="flex:1;">Ajouter</button>
                <button type="button" class="btn-primary" style="background:#ef4444; flex:1;" onclick="document.getElementById('modalAddTransaction').style.display='none'">Annuler</button>
            </div>
        </form>
    </div>
</div>

<script>
function deleteTransaction(id) {
    if(confirm('Supprimer cette transaction ?')) {
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?= BASE_URL ?>/transaction/delete';
        var input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'id';
        input.value = id;
        form.appendChild(input);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

</body>
</html>