<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SuiviBudget - Catégories</title>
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
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: 0.3s;
}
.btn-primary:hover { background: #1d4ed8; transform: translateY(-2px); }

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
.stat-value { font-size: 32px; font-weight: 700; }
.stat-sub { color: #6b7280; font-size: 12px; margin-top: 5px; }

.categories-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}
.category-card {
    background: #101d3a;
    border-radius: 20px;
    padding: 20px;
    transition: 0.3s;
}
.category-card:hover { transform: translateY(-3px); background: #162857; }
.category-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}
.category-name { font-size: 18px; font-weight: 600; }
.budget-numbers {
    display: flex;
    justify-content: space-between;
    margin: 15px 0;
}
.progress-bar {
    background: #1e293b;
    height: 8px;
    border-radius: 10px;
    margin: 10px 0;
    overflow: hidden;
}
.progress-fill { height: 100%; border-radius: 10px; }
.category-footer {
    display: flex;
    justify-content: space-between;
    margin-top: 15px;
    font-size: 12px;
    color: #6b7280;
}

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
    .stats-grid { grid-template-columns: repeat(2, 1fr); }
    .categories-grid { grid-template-columns: 1fr; }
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
        <li class="active"><a href="<?= BASE_URL ?>/categories"><i class="fa fa-tags"></i> <span>Catégories</span></a></li>
        <li><a href="<?= BASE_URL ?>/budget_partage"><i class="fa fa-users"></i> <span>Budget Partagé</span></a></li>
        <li><a href="<?= BASE_URL ?>/profil"><i class="fa fa-user"></i> <span>Profil</span></a></li>
        <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
        <li><a href="<?= BASE_URL ?>/admin/users"><i class="fa fa-cog"></i> <span>Administration</span></a></li>
        <?php endif; ?>
        <li><a href="<?= BASE_URL ?>/auth/logout"><i class="fa fa-sign-out-alt"></i> <span>Déconnexion</span></a></li>
    </ul>
</div>

<div class="main-content">
    <div class="page-header">
        <div>
            <h1>Catégories</h1>
            <p>Gérez vos limites budgétaires par catégorie</p>
        </div>
        <button class="btn-primary" onclick="document.getElementById('modalAddCategorie').style.display='flex'">
            <i class="fa fa-plus"></i> Nouvelle catégorie
        </button>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h4>📁 Total Catégories</h4>
            <div class="stat-value"><?= $totalCategories ?></div>
            <div class="stat-sub"><?= $categoriesActives ?> actives</div>
        </div>
        <div class="stat-card">
            <h4>💰 Budget Total</h4>
            <div class="stat-value"><?= number_format($budgetTotal, 3) ?> DT</div>
        </div>
        <div class="stat-card">
            <h4>📊 Dépenses</h4>
            <div class="stat-value"><?= number_format($depensesTotal, 3) ?> DT</div>
            <div class="stat-sub"><?= $pourcentageConsomme ?>% du budget</div>
        </div>
        <div class="stat-card">
            <h4>✅ Restant</h4>
            <div class="stat-value"><?= number_format(max(0, $budgetTotal - $depensesTotal), 3) ?> DT</div>
        </div>
    </div>

    <div class="categories-grid">
        <?php if(empty($categories)): ?>
            <div class="category-card" style="grid-column: span 2; text-align:center;">
                <p>Aucune catégorie pour le moment.</p>
                <button class="btn-primary" style="margin-top:15px;" onclick="document.getElementById('modalAddCategorie').style.display='flex'">+ Créer une catégorie</button>
            </div>
        <?php else: ?>
            <?php foreach($categories as $cat):
                $depense = $depensesParCategorie[$cat->id] ?? 0;
                $reste = $cat->plafond - $depense;
                $pourcentage = $cat->plafond > 0 ? ($depense / $cat->plafond) * 100 : 0;
                $pourcentageClass = $pourcentage >= 100 ? '#ef4444' : ($pourcentage >= 80 ? '#f59e0b' : '#22c55e');
                $statusText = $pourcentage >= 100 ? 'Dépassé' : ($pourcentage >= 80 ? 'Proche limite' : 'Bon');
            ?>
            <div class="category-card">
                <div class="category-header">
                    <div class="category-name"><?= htmlspecialchars($cat->nom) ?></div>
                </div>
                <div class="budget-numbers">
                    <div><strong>Budget:</strong> <?= number_format($cat->plafond, 3) ?> DT</div>
                    <div><strong>Dépensé:</strong> <?= number_format($depense, 3) ?> DT</div>
                    <div><strong>Restant:</strong> <?= number_format(max(0, $reste), 3) ?> DT</div>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width:<?= min(100, $pourcentage) ?>%; background:<?= $pourcentageClass ?>;"></div>
                </div>
                <div class="category-footer">
                    <span>📊 <?= $statusText ?> - <?= round($pourcentage, 1) ?>%</span>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Ajouter Catégorie -->
<div id="modalAddCategorie" class="modal">
    <div class="modal-content">
        <h3 style="margin-bottom:20px;">➕ Nouvelle catégorie</h3>
        <form method="POST" action="<?= BASE_URL ?>/category/create">
            <div style="margin-bottom:15px;">
                <label>Nom de la catégorie</label>
                <input type="text" name="nom" required>
            </div>
            <div style="margin-bottom:15px;">
                <label>Plafond budgétaire (DT)</label>
                <input type="number" name="plafond" step="0.001" required>
            </div>
            <div style="margin-bottom:15px;">
                <label>Type</label>
                <select name="type">
                    <option value="depense">Dépense</option>
                    <option value="revenu">Revenu</option>
                </select>
            </div>
            <div style="display:flex; gap:15px; margin-top:20px;">
                <button type="submit" class="btn-primary" style="flex:1;">Créer</button>
                <button type="button" class="btn-primary" style="background:#ef4444; flex:1;" onclick="document.getElementById('modalAddCategorie').style.display='none'">Annuler</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>