<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SuiviBudget</title>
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
        <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
            <!-- ========== MENU POUR ADMIN UNIQUEMENT ========== -->
            <li class="<?= ($_GET['url'] ?? '') == 'admin/users' ? 'active' : '' ?>">
                <a href="<?= BASE_URL ?>/admin/users">
                    <i class="fa fa-users"></i> <span>Gestion utilisateurs</span>
                </a>
            </li>
            <li class="<?= ($_GET['url'] ?? '') == 'admin/stats' ? 'active' : '' ?>">
                <a href="<?= BASE_URL ?>/admin/stats">
                    <i class="fa fa-chart-pie"></i> <span>Statistiques globales</span>
                </a>
            </li>
        <?php else: ?>
            <!-- ========== MENU POUR UTILISATEUR NORMAL ========== -->
            <li class="<?= ($_GET['url'] ?? '') == 'dashboard' ? 'active' : '' ?>">
                <a href="<?= BASE_URL ?>/dashboard">
                    <i class="fa fa-chart-line"></i> <span>Tableau de bord</span>
                </a>
            </li>
            <li class="<?= ($_GET['url'] ?? '') == 'transactions' ? 'active' : '' ?>">
                <a href="<?= BASE_URL ?>/transactions">
                    <i class="fa fa-money-bill"></i> <span>Transactions</span>
                </a>
            </li>
            <li class="<?= ($_GET['url'] ?? '') == 'budget/list' ? 'active' : '' ?>">
                <a href="<?= BASE_URL ?>/budget/list">
                    <i class="fa fa-wallet"></i> <span>Budgets</span>
                </a>
            </li>
            <li class="<?= ($_GET['url'] ?? '') == 'categories' ? 'active' : '' ?>">
                <a href="<?= BASE_URL ?>/categories">
                    <i class="fa fa-tags"></i> <span>Catégories</span>
                </a>
            </li>
            <li class="<?= ($_GET['url'] ?? '') == 'budget_partage' ? 'active' : '' ?>">
                <a href="<?= BASE_URL ?>/budget_partage">
                    <i class="fa fa-users"></i> <span>Budget Partagé</span>
                </a>
            </li>
            <li class="<?= ($_GET['url'] ?? '') == 'profil' ? 'active' : '' ?>">
                <a href="<?= BASE_URL ?>/profil">
                    <i class="fa fa-user"></i> <span>Profil</span>
                </a>
            </li>
        <?php endif; ?>
        <!-- Déconnexion pour tous -->
        <li>
            <a href="<?= BASE_URL ?>/auth/logout">
                <i class="fa fa-sign-out-alt"></i> <span>Déconnexion</span>
            </a>
        </li>
    </ul>
</div>

<div class="main-content"></div>