<?php
session_start();

define('ROOT', dirname(__FILE__));
define('BASE_URL', 'http://localhost/budget_manager');

// ========== 1. CHARGER D'ABORD LES FICHIERS CORE ==========
require_once ROOT . '/core/Controller.php';
require_once ROOT . '/core/Model.php';
require_once ROOT . '/core/Router.php';

// ========== 2. CHARGER LA CONFIGURATION BDD ==========
require_once ROOT . '/config/Database.php';

// ========== 3. CHARGER LES MODÈLES ==========
foreach(glob(ROOT . '/models/*.php') as $file) {
    require_once $file;
}

// ========== 4. CHARGER LES CONTRÔLEURS ==========
foreach(glob(ROOT . '/controllers/*.php') as $file) {
    require_once $file;
}

// ========== 5. LANCER LE ROUTEUR ==========
$router = new Router();
$router->dispatch($_GET['url'] ?? '');