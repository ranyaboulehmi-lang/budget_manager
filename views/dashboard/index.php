<?php
// Pas de déclaration de classe ici ! Juste le HTML
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SuiviBudget Dashboard</title>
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

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    flex-wrap: wrap;
    gap: 15px;
}

.search {
    background: #141f31;
    border: none;
    color: white;
    padding: 12px 20px;
    width: 400px;
    border-radius: 12px;
}
.search::placeholder { color: #6b7280; }

.btn {
    background: #2563eb;
    color: white;
    border: none;
    padding: 12px 18px;
    border-radius: 12px;
    cursor: pointer;
    transition: 0.3s;
}
.btn:hover { background: #1d4ed8; transform: translateY(-2px); }

.welcome { margin-bottom: 25px; }
.welcome h2 { font-size: 24px; margin-bottom: 8px; }
.welcome p { color: #9ca3af; }

.cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 25px;
}
.card {
    background: #141c2e;
    padding: 20px;
    border-radius: 18px;
    transition: 0.3s;
}
.card:hover { transform: translateY(-3px); background: #1a253b; }
.card h4 { color: #9ca3af; margin-bottom: 10px; font-size: 14px; }
.card .value { font-size: 32px; font-weight: 700; }
.card .value.positive { color: #22c55e; }
.card .value.negative { color: #ef4444; }

.content {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 20px;
    margin-bottom: 25px;
}
.chart, .expenses, .transactions {
    background: #141c2e;
    border-radius: 18px;
    padding: 20px;
}
.chart h3, .expenses h3, .transactions h3 { margin-bottom: 15px; font-size: 18px; }

.chart-bars {
    height: 250px;
    display: flex;
    align-items: flex-end;
    gap: 15px;
    margin-top: 20px;
}
.bar {
    flex: 1;
    background: #3b82f6;
    border-radius: 8px 8px 0 0;
    transition: 0.3s;
    min-height: 10px;
}
.bar:hover { background: #60a5fa; }

.expense-item { margin: 20px 0; }
.expense-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 8px;
    color: #cbd5e1;
    font-size: 14px;
}
.progress {
    background: #23324f;
    height: 8px;
    border-radius: 10px;
    overflow: hidden;
}
.progress span { display: block; height: 100%; border-radius: 10px; }

.transactions ul { list-style: none; }
.transactions li {
    display: flex;
    justify-content: space-between;
    padding: 14px 0;
    border-bottom: 1px solid rgba(255,255,255,.08);
}
.transactions li:last-child { border-bottom: none; }
.positive { color: #22c55e; }
.negative { color: #ef4444; }

@media (max-width: 1000px) {
    .cards { grid-template-columns: 1fr; }
    .content { grid-template-columns: 1fr; }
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
        <li class="active"><a href="<?= BASE_URL ?>/dashboard"><i class="fa fa-chart-line"></i> <span>Tableau de bord</span></a></li>
        <li><a href="<?= BASE_URL ?>/transactions"><i class="fa fa-money-bill"></i> <span>Transactions</span></a></li>
        <li><a href="<?= BASE_URL ?>/budget/list"><i class="fa fa-wallet"></i> <span>Budgets</span></a></li>
        <li><a href="<?= BASE_URL ?>/categories"><i class="fa fa-tags"></i> <span>Catégories</span></a></li>
        <li><a href="<?= BASE_URL ?>/budget_partage"><i class="fa fa-users"></i> <span>Budget Partagé</span></a></li>
        <li><a href="<?= BASE_URL ?>/profil"><i class="fa fa-user"></i> <span>Profil</span></a></li>
        <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
        <li><a href="<?= BASE_URL ?>/admin/users"><i class="fa fa-cog"></i> <span>Administration</span></a></li>
        <?php endif; ?>
        <li><a href="<?= BASE_URL ?>/auth/logout"><i class="fa fa-sign-out-alt"></i> <span>Déconnexion</span></a></li>
    </ul>
</div>

<div class="main-content">
    <div class="topbar">
        <input class="search" placeholder="Rechercher une transaction...">
        <button class="btn" onclick="window.location.href='<?= BASE_URL ?>/transactions'">+ Nouvelle Transaction</button>
    </div>

    <div class="welcome">
        <h2>Bonjour, <?= htmlspecialchars($userName ?? 'Utilisateur') ?> 👋</h2>
        <p>Aujourd'hui est votre journée pour gérer vos finances.</p>
    </div>

    <div class="cards">
        <div class="card">
            <h4>💰 Solde Total</h4>
            <div class="value <?= ($soldeDisponible ?? 0) >= 0 ? 'positive' : 'negative' ?>"><?= number_format($soldeDisponible ?? 0, 3) ?> DT</div>
        </div>
        <div class="card">
            <h4>📈 Revenus Mensuels</h4>
            <div class="value positive"><?= number_format($totalRevenus ?? 0, 3) ?> DT</div>
        </div>
        <div class="card">
            <h4>📉 Dépenses Mensuelles</h4>
            <div class="value negative"><?= number_format($totalDepenses ?? 0, 3) ?> DT</div>
        </div>
    </div>

    <div class="content">
        <div class="chart">
            <h3>📊 Évolution du Solde</h3>
            <div class="chart-bars">
                <?php if(empty($depensesParMois ?? [])): ?>
                    <div style="text-align:center; width:100%; color:#6b7280;">Aucune donnée</div>
                <?php else: ?>
                    <?php 
                    $maxDepense = max(array_column($depensesParMois, 'total'));
                    if($maxDepense == 0) $maxDepense = 1;
                    foreach($depensesParMois as $d): 
                        $height = ($d->total / $maxDepense) * 100;
                        if($height < 10) $height = 10;
                    ?>
                    <div class="bar" style="height:<?= $height ?>%;" title="<?= $d->mois ?>: <?= number_format($d->total, 3) ?> DT"></div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <div style="display:flex; justify-content:space-between; margin-top:10px; color:#6b7280; font-size:12px;">
                <?php foreach($depensesParMois ?? [] as $d): ?>
                <span><?= $d->mois ?></span>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="expenses">
            <h3>🎯 Répartition Dépenses</h3>
            <?php if(empty($depensesParCategorie ?? [])): ?>
                <p style="color:#6b7280; text-align:center; padding:20px;">Aucune dépense enregistrée</p>
            <?php else: ?>
                <?php 
                $totalDepensesCategorie = $totalDepensesCategorie ?? 0;
                $colors = ['#3b82f6', '#f59e0b', '#10b981', '#ef4444'];
                foreach($depensesParCategorie as $cat): 
                    $pourcentage = $totalDepensesCategorie > 0 ? ($cat->total / $totalDepensesCategorie) * 100 : 0;
                ?>
                <div class="expense-item">
                    <div class="expense-header">
                        <span><?= htmlspecialchars($cat->categorie) ?></span>
                        <span><?= round($pourcentage) ?>%</span>
                    </div>
                    <div class="progress">
                        <span style="width:<?= $pourcentage ?>%; background:<?= $colors[array_rand($colors)] ?>;"></span>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="transactions">
        <h3>🔄 Transactions Récentes</h3>
        <ul>
            <?php if(empty($recentTransactions ?? [])): ?>
                <li><span>Aucune transaction</span><span></span></li>
            <?php else: ?>
                <?php foreach($recentTransactions as $t): ?>
                <li>
                    <span><?= htmlspecialchars($t->description ?? $t->categorie_nom ?? 'Transaction') ?></span>
                    <span class="<?= $t->type == 'revenu' ? 'positive' : 'negative' ?>">
                        <?= $t->type == 'revenu' ? '+' : '-' ?> <?= number_format($t->montant, 3) ?> DT
                    </span>
                </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>
</div>

</body>
</html>