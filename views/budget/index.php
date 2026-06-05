<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SuiviBudget - Mes Budgets</title>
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
    transition: 0.3s;
}
.stat-card:hover { transform: translateY(-3px); background: #162857; }
.stat-card h4 { color: #9ca3af; font-size: 14px; margin-bottom: 10px; }
.stat-value { font-size: 28px; font-weight: 700; margin-bottom: 8px; }
.stat-sub { color: #6b7280; font-size: 12px; }
.stat-sub.warning { color: #f59e0b; }
.stat-sub.danger { color: #ef4444; }

.search-bar {
    display: flex;
    gap: 15px;
    margin-bottom: 25px;
}
.search-input {
    flex: 1;
    background: #141f31;
    border: none;
    padding: 12px 20px;
    border-radius: 12px;
    color: white;
}
.search-input::placeholder { color: #6b7280; }

.categories-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-bottom: 30px;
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
    margin-bottom: 15px;
}
.category-name { font-size: 18px; font-weight: 600; }
.category-period { color: #6b7280; font-size: 12px; }

.category-amount {
    font-size: 24px;
    font-weight: 700;
    margin: 10px 0;
}
.category-amount span { font-size: 14px; color: #6b7280; font-weight: normal; }

.progress-bar {
    background: #1e293b;
    height: 8px;
    border-radius: 10px;
    margin: 15px 0;
    overflow: hidden;
}
.progress-fill { height: 100%; border-radius: 10px; }

.category-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 15px;
}
.category-status {
    font-size: 12px;
    padding: 4px 10px;
    border-radius: 20px;
}
.status-good { background: rgba(34,197,94,0.2); color: #22c55e; }
.status-warning { background: rgba(245,158,11,0.2); color: #f59e0b; }
.status-danger { background: rgba(239,68,68,0.2); color: #ef4444; }

.btn-details {
    background: none;
    border: none;
    color: #60a5fa;
    cursor: pointer;
    font-size: 13px;
}

.shared-section {
    background: #101d3a;
    border-radius: 20px;
    padding: 20px;
    margin-top: 20px;
}
.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}
.shared-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
}
.shared-card {
    background: #0a1430;
    border-radius: 15px;
    padding: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.shared-card h4 { margin-bottom: 5px; }
.shared-card p { color: #6b7280; font-size: 12px; }

/* Section Alertes */
.alertes-section {
    background: #101d3a;
    border-radius: 20px;
    padding: 20px;
    margin-bottom: 30px;
}
.alertes-section h3 {
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.alert-item {
    padding: 12px;
    margin-bottom: 10px;
    border-radius: 10px;
}
.alert-seuil {
    background: rgba(245,158,11,0.2);
    border-left: 3px solid #f59e0b;
}
.alert-depassement {
    background: rgba(239,68,68,0.2);
    border-left: 3px solid #ef4444;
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
    .shared-grid { grid-template-columns: 1fr; }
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
        <li class="active"><a href="<?= BASE_URL ?>/budget/list"><i class="fa fa-wallet"></i> <span>Budgets</span></a></li>
        <li><a href="<?= BASE_URL ?>/categories"><i class="fa fa-tags"></i> <span>Catégories</span></a></li>
        <li><a href="#"><i class="fa fa-users"></i> <span>Budget Partagé</span></a></li>
        <li><a href="#"><i class="fa fa-user"></i> <span>Profil</span></a></li>
        <li><a href="<?= BASE_URL ?>/auth/logout"><i class="fa fa-sign-out-alt"></i> <span>Déconnexion</span></a></li>
    </ul>
</div>

<div class="main-content">
    <div class="page-header">
        <div>
            <h1>Vue d'ensemble</h1>
            <p>Gérez vos limites de dépenses mensuelles pour <?= date('F Y') ?></p>
        </div>
        <button class="btn-primary" onclick="document.getElementById('modalAddBudget').style.display='flex'">
            <i class="fa fa-plus"></i> Nouveau Budget
        </button>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <h4>💰 TOTAL BUDGETÉ</h4>
            <div class="stat-value"><?= number_format($totalBudgete, 3) ?> DT</div>
            <div class="stat-sub"><?= $nbBudgets ?> budgets actifs</div>
        </div>
        <div class="stat-card">
            <h4>📉 TOTAL DÉPENSÉ</h4>
            <div class="stat-value"><?= number_format($totalDepense, 3) ?> DT</div>
            <div class="stat-sub"><?= $pourcentageConsomme ?>% du total</div>
        </div>
        <div class="stat-card">
            <h4>✅ RESTE À DÉPENSER</h4>
            <div class="stat-value"><?= number_format(max(0, $resteADepenser), 3) ?> DT</div>
            <div class="stat-sub">Valide pour 30 jours</div>
        </div>
        <div class="stat-card">
            <h4>⚠️ ALERTES</h4>
            <div class="stat-value"><?= $nbAlertes ?></div>
            <div class="stat-sub warning">Budgets seuils critiques atteints</div>
        </div>
    </div>

    <!-- SECTION ALERTES DÉTAILLÉES -->
    <?php if(!empty($alertesListe)): ?>
    <div class="alertes-section">
        <h3><i class="fa fa-bell"></i> Alertes</h3>
        <?php foreach($alertesListe as $alerte): ?>
        <div class="alert-item <?= $alerte['type'] == 'depassement' ? 'alert-depassement' : 'alert-seuil' ?>">
            <strong><?= htmlspecialchars($alerte['message']) ?></strong>
            <br>
            <small style="color:#9ca3af;">Budget: <?= htmlspecialchars($alerte['budget_nom']) ?> - <?= date('d/m/Y H:i', strtotime($alerte['date_heure'])) ?></small>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Search -->
    <div class="search-bar">
        <input type="text" class="search-input" id="searchInput" placeholder="Rechercher une catégorie..." onkeyup="filterCategories()">
        <button class="btn-primary" style="padding:12px 20px;"><i class="fa fa-sliders-h"></i> Filtrer</button>
    </div>

    <!-- Catégories -->
    <div class="categories-grid" id="categoriesGrid">
        <?php if(empty($categories)): ?>
            <div class="category-card" style="grid-column: span 2; text-align:center;">
                <p>Aucune catégorie avec dépenses pour le moment.</p>
                <button class="btn-primary" style="margin-top:15px;" onclick="window.location.href='<?= BASE_URL ?>/categories'">+ Ajouter une catégorie</button>
            </div>
        <?php else: ?>
            <?php foreach($categories as $cat): 
                $pourcentage = $cat->plafond > 0 ? ($cat->total / $cat->plafond) * 100 : 0;
                $statusClass = $pourcentage >= 100 ? 'status-danger' : ($pourcentage >= 80 ? 'status-warning' : 'status-good');
                $statusText = $pourcentage >= 100 ? '🔴 Limite dépassée' : ($pourcentage >= 80 ? '⚠️ Proche de la limite' : '✅ Bon');
            ?>
            <div class="category-card category-item" data-name="<?= strtolower($cat->categorie) ?>">
                <div class="category-header">
                    <div class="category-name">🍽️ <?= htmlspecialchars($cat->categorie) ?></div>
                    <div class="category-period">Mensuel</div>
                </div>
                <div class="category-amount"><?= number_format($cat->total, 3) ?> DT <span>/ <?= number_format($cat->plafond ?? 0, 3) ?> DT</span></div>
                <div class="progress-bar"><div class="progress-fill" style="width:<?= min(100, $pourcentage) ?>%; background:<?= $pourcentage >= 100 ? '#ef4444' : ($pourcentage >= 80 ? '#f59e0b' : '#22c55e') ?>;"></div></div>
                <div class="category-footer">
                    <span class="category-status <?= $statusClass ?>"><?= $statusText ?> - <?= round($pourcentage, 1) ?>%</span>
                    <button class="btn-details" onclick="alert('Détails <?= $cat->categorie ?>')">Détails →</button>
                </div>
                <div style="font-size:12px; color:#6b7280; margin-top:10px;">📅 Dernier achat récent</div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Budgets Partagés -->
    <div class="shared-section">
        <div class="section-header">
            <h3><i class="fa fa-users"></i> Budgets Partagés</h3>
            <div>
                <button class="btn-primary" style="padding:8px 16px; font-size:13px; margin-right:10px;" onclick="document.getElementById('modalJoinBudget').style.display='flex'">
                    <i class="fa fa-sign-in-alt"></i> Rejoindre
                </button>
                <button class="btn-primary" style="padding:8px 16px; font-size:13px;" onclick="document.getElementById('modalAddBudgetPartage').style.display='flex'">
                    <i class="fa fa-plus"></i> Créer
                </button>
            </div>
        </div>
        <p style="color:#9ca3af; margin-bottom:20px;">Collaborez sur vos finances avec votre famille ou vos amis.</p>
        <div class="shared-grid">
            <?php if(empty($budgetsPartages)): ?>
                <div class="shared-card" style="grid-column: span 2; justify-content:center;">
                    <p>Aucun budget partagé</p>
                </div>
            <?php else: ?>
                <?php foreach($budgetsPartages as $bp): ?>
                <div class="shared-card">
                    <div>
                        <h4><?= htmlspecialchars($bp['nom']) ?></h4>
                        <p><?= number_format($bp['reste'], 3) ?> DT restant</p>
                        <?php if(!empty($bp['code'])): ?>
                        <p style="font-size:10px; color:#6b7280;">Code: <?= $bp['code'] ?></p>
                        <?php endif; ?>
                    </div>
                    <button class="btn-details" onclick="alert('Détails <?= htmlspecialchars($bp['nom']) ?>')">Voir →</button>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modals -->
<div id="modalAddBudget" class="modal">
    <div class="modal-content">
        <h3 style="margin-bottom:20px;">➕ Nouveau Budget</h3>
        <form method="POST" action="<?= BASE_URL ?>/budget/create">
            <div style="margin-bottom:15px;">
                <label>Nom du budget</label>
                <input type="text" name="nom" required>
            </div>
            <div style="margin-bottom:15px;">
                <label>Plafond (DT)</label>
                <input type="number" name="plafond" step="0.001" required>
            </div>
            <div style="margin-bottom:15px;">
                <label>Période</label>
                <select name="periode">
                    <option>Mensuel</option>
                    <option>Hebdomadaire</option>
                    <option>Annuel</option>
                </select>
            </div>
            <div style="display:flex; gap:15px; margin-top:20px;">
                <button type="submit" class="btn-primary" style="flex:1;">Créer</button>
                <button type="button" class="btn-primary" style="background:#ef4444; flex:1;" onclick="document.getElementById('modalAddBudget').style.display='none'">Annuler</button>
            </div>
        </form>
    </div>
</div>

<div id="modalAddBudgetPartage" class="modal">
    <div class="modal-content">
        <h3 style="margin-bottom:20px;">➕ Nouveau Budget Partagé</h3>
        <form method="POST" action="<?= BASE_URL ?>/budget/create">
            <input type="hidden" name="type" value="partage">
            <div style="margin-bottom:15px;">
                <label>Nom du budget</label>
                <input type="text" name="nom" required>
            </div>
            <div style="margin-bottom:15px;">
                <label>Plafond (DT)</label>
                <input type="number" name="plafond" step="0.001" required>
            </div>
            <div style="margin-bottom:15px;">
                <label>Période</label>
                <select name="periode">
                    <option>Mensuel</option>
                    <option>Hebdomadaire</option>
                    <option>Annuel</option>
                </select>
            </div>
            <div style="display:flex; gap:15px; margin-top:20px;">
                <button type="submit" class="btn-primary" style="flex:1;">Créer</button>
                <button type="button" class="btn-primary" style="background:#ef4444; flex:1;" onclick="document.getElementById('modalAddBudgetPartage').style.display='none'">Annuler</button>
            </div>
        </form>
    </div>
</div>

<div id="modalJoinBudget" class="modal">
    <div class="modal-content">
        <h3 style="margin-bottom:20px;">🔑 Rejoindre un budget partagé</h3>
        <form method="POST" action="<?= BASE_URL ?>/budget/rejoindre">
            <div style="margin-bottom:15px;">
                <label>Code d'invitation</label>
                <input type="text" name="code_invitation" placeholder="Ex: ABC12345" required>
            </div>
            <div style="display:flex; gap:15px; margin-top:20px;">
                <button type="submit" class="btn-primary" style="flex:1;">Rejoindre</button>
                <button type="button" class="btn-primary" style="background:#ef4444; flex:1;" onclick="document.getElementById('modalJoinBudget').style.display='none'">Annuler</button>
            </div>
        </form>
    </div>
</div>

<script>
function filterCategories() {
    let input = document.getElementById('searchInput').value.toLowerCase();
    let categories = document.querySelectorAll('.category-item');
    categories.forEach(cat => {
        let name = cat.getAttribute('data-name');
        if(name.includes(input)) {
            cat.style.display = '';
        } else {
            cat.style.display = 'none';
        }
    });
}
</script>

</body>
</html>