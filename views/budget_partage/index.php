<?php 
$current_url = $_GET['url'] ?? ''; 
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SuiviBudget - Budget Partagé</title>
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
.btn-outline {
    background: transparent;
    border: 1px solid #2563eb;
    color: #60a5fa;
}
.btn-outline:hover { background: #2563eb; color: white; }

.stats-card {
    background: linear-gradient(135deg, #1e3a8a, #2563eb);
    border-radius: 20px;
    padding: 25px;
    margin-bottom: 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
}
.stats-card h2 { font-size: 14px; color: rgba(255,255,255,0.7); margin-bottom: 10px; }
.stats-card .big-number { font-size: 42px; font-weight: 700; }
.stats-card .buttons { display: flex; gap: 10px; }

.card {
    background: #101d3a;
    border-radius: 20px;
    padding: 20px;
    margin-bottom: 20px;
}
.card h3 { margin-bottom: 20px; font-size: 18px; display: flex; align-items: center; gap: 10px; }

.two-columns {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 30px;
}

.collaborators-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
}
.collaborator-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px;
    background: #0a1430;
    border-radius: 12px;
}
.collaborator-avatar {
    width: 40px;
    height: 40px;
    background: #2563eb;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}

.repartition-item { margin-bottom: 15px; }
.repartition-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 8px;
}
.progress-bar {
    background: #1e293b;
    height: 8px;
    border-radius: 10px;
    overflow: hidden;
}
.progress-fill { height: 100%; border-radius: 10px; }

.activity-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
}
.activity-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px;
    background: #0a1430;
    border-radius: 12px;
}
.activity-amount { font-weight: 700; }
.activity-amount.positive { color: #22c55e; }
.activity-amount.negative { color: #ef4444; }

.empty-state {
    text-align: center;
    padding: 50px;
    background: #101d3a;
    border-radius: 20px;
}
.empty-state i { font-size: 48px; color: #2563eb; margin-bottom: 20px; }
.empty-state h3 { margin-bottom: 10px; }
.empty-state p { color: #9ca3af; margin-bottom: 20px; }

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
    .two-columns { grid-template-columns: 1fr; }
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
        <li class="active"><a href="<?= BASE_URL ?>/budget_partage"><i class="fa fa-users"></i> <span>Budget Partagé</span></a></li>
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
            <h1>Budget Partagé</h1>
            <p>Gérez vos finances en famille ou entre amis</p>
        </div>
        <div>
            <button class="btn-primary" onclick="document.getElementById('modalAddBudget').style.display='flex'">
                <i class="fa fa-plus"></i> Nouveau budget
            </button>
            <button class="btn-primary btn-outline" style="margin-left:10px;" onclick="document.getElementById('modalJoinBudget').style.display='flex'">
                <i class="fa fa-sign-in-alt"></i> Rejoindre
            </button>
        </div>
    </div>

    <?php if(empty($budgetsPartages)): ?>
        <div class="empty-state">
            <i class="fa fa-users"></i>
            <h3>Aucun budget partagé</h3>
            <p>Créez un budget partagé ou rejoignez-en un avec un code d'invitation</p>
            <button class="btn-primary" onclick="document.getElementById('modalAddBudget').style.display='flex'">Créer un budget</button>
            <button class="btn-primary btn-outline" style="margin-left:10px;" onclick="document.getElementById('modalJoinBudget').style.display='flex'">Rejoindre avec un code</button>
        </div>
    <?php else: ?>
        <?php foreach($budgetsPartages as $bp): ?>
        <div class="stats-card">
            <div>
                <h2><?= htmlspecialchars($bp['nom']) ?></h2>
                <div class="big-number"><?= number_format($bp['solde_total'], 3) ?> DT</div>
                <div style="font-size:12px; color:rgba(255,255,255,0.7);">Plafond: <?= number_format($bp['plafond'], 3) ?> DT</div>
                <?php if(!empty($bp['code'])): ?>
                <div style="font-size:11px; color:#60a5fa; margin-top:5px;">Code: <?= $bp['code'] ?></div>
                <?php endif; ?>
            </div>
            <div class="buttons">
                <button class="btn-primary btn-outline" onclick="openContributionModal(<?= $bp['id'] ?>, '<?= htmlspecialchars($bp['nom']) ?>')">
                    <i class="fa fa-plus"></i> Ajouter un apport
                </button>
            </div>
        </div>

        <div class="two-columns">
            <div class="card">
                <h3><i class="fa fa-users"></i> Collaborateurs</h3>
                <div class="collaborators-list">
                    <?php foreach($bp['membres'] as $membre): ?>
                    <div class="collaborator-item">
                        <div style="display:flex; align-items:center; gap:12px;">
                            <div class="collaborator-avatar"><?= strtoupper(substr($membre->nom, 0, 1)) ?></div>
                            <div>
                                <strong><?= htmlspecialchars($membre->nom) ?></strong>
                                <p style="font-size:11px; color:#6b7280;"><?= htmlspecialchars($membre->role) ?></p>
                            </div>
                        </div>
                        <span>✓</span>
                    </div>
                    <?php endforeach; ?>
                </div>

                <h3 style="margin-top:20px;"><i class="fa fa-chart-pie"></i> Répartition des Apports</h3>
                <?php 
                $totalApports = array_sum($bp['apports']);
                if($totalApports > 0):
                    foreach($bp['apports'] as $membreId => $montant): 
                        $pourcentage = ($montant / $totalApports) * 100;
                        $membre = $bp['membresById'][$membreId] ?? null;
                        if(!$membre) continue;
                ?>
                <div class="repartition-item">
                    <div class="repartition-header">
                        <span><?= htmlspecialchars($membre->nom) ?></span>
                        <span><?= number_format($montant, 3) ?> DT (<?= round($pourcentage) ?>%)</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width:<?= $pourcentage ?>%; background:#2563eb;"></div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php else: ?>
                <p style="color:#6b7280; text-align:center;">Aucun apport pour le moment</p>
                <?php endif; ?>
            </div>

            <div class="card">
                <h3><i class="fa fa-history"></i> Activité Récente</h3>
                <div class="activity-list">
                    <?php if(empty($bp['recent_activity'])): ?>
                        <p style="color:#6b7280; text-align:center;">Aucune activité récente</p>
                    <?php else: ?>
                        <?php foreach($bp['recent_activity'] as $activity): ?>
                        <div class="activity-item">
                            <div><i class="fa fa-<?= $activity['icon'] ?>"></i></div>
                            <div style="flex:1;">
                                <strong><?= htmlspecialchars($activity['message']) ?></strong>
                                <p style="font-size:12px; color:#6b7280;"><?= $activity['description'] ?> - <?= $activity['date'] ?></p>
                            </div>
                            <div class="activity-amount <?= $activity['type'] == 'depense' ? 'negative' : 'positive' ?>">
                                <?= $activity['type'] == 'depense' ? '-' : '+' ?> <?= number_format($activity['montant'], 3) ?> DT
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Modal Créer Budget -->
<div id="modalAddBudget" class="modal">
    <div class="modal-content">
        <h3 style="margin-bottom:20px;">➕ Nouveau budget partagé</h3>
        <form method="POST" action="<?= BASE_URL ?>/budget_partage/create">
            <div style="margin-bottom:15px;">
                <label>Nom du budget</label>
                <input type="text" name="nom" required>
            </div>
            <div style="margin-bottom:15px;">
                <label>Plafond total (DT)</label>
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

<!-- Modal Rejoindre Budget -->
<div id="modalJoinBudget" class="modal">
    <div class="modal-content">
        <h3 style="margin-bottom:20px;">🔑 Rejoindre un budget partagé</h3>
        <form method="POST" action="<?= BASE_URL ?>/budget_partage/rejoindre">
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

<!-- Modal Ajouter Apport -->
<div id="modalAddContribution" class="modal">
    <div class="modal-content">
        <h3 style="margin-bottom:20px;">💰 Ajouter un apport</h3>
        <form method="POST" action="<?= BASE_URL ?>/budget_partage/add_contribution">
            <input type="hidden" name="budget_id" id="contribution_budget_id">
            <div style="margin-bottom:15px;">
                <label>Budget</label>
                <input type="text" id="contribution_budget_nom" style="background:#141f31; padding:12px; border-radius:12px; width:100%;" readonly>
            </div>
            <div style="margin-bottom:15px;">
                <label>Montant (DT)</label>
                <input type="number" name="montant" step="0.001" required>
            </div>
            <div style="margin-bottom:15px;">
                <label>Message</label>
                <input type="text" name="message" placeholder="Versement mensuel">
            </div>
            <div style="display:flex; gap:15px; margin-top:20px;">
                <button type="submit" class="btn-primary" style="flex:1;">Ajouter</button>
                <button type="button" class="btn-primary" style="background:#ef4444; flex:1;" onclick="document.getElementById('modalAddContribution').style.display='none'">Annuler</button>
            </div>
        </form>
    </div>
</div>

<script>
function openContributionModal(budgetId, budgetNom) {
    document.getElementById('contribution_budget_id').value = budgetId;
    document.getElementById('contribution_budget_nom').value = budgetNom;
    document.getElementById('modalAddContribution').style.display = 'flex';
}
</script>

</body>
</html>