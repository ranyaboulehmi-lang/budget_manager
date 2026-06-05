<?php
class Router {
    private $routes = [];
    
    public function add($method, $url, $handler, $role = null) {
        $this->routes[] = ['method' => $method, 'url' => $url, 'handler' => $handler, 'role' => $role];
    }
    
    public function dispatch($url) {
        $url = rtrim($url, '/');
        
        // ============ PAGES PUBLIQUES ============
        $this->add('GET', '', 'HomeController@index');
        $this->add('GET', 'home', 'HomeController@index');
        $this->add('GET', 'auth/login', 'AuthController@loginForm');
        $this->add('POST', 'auth/login', 'AuthController@login');
        $this->add('GET', 'auth/register', 'AuthController@registerForm');
        $this->add('POST', 'auth/register', 'AuthController@register');
        $this->add('GET', 'auth/logout', 'AuthController@logout');
        
        // ============ PAGES ADMIN ============
        $this->add('GET', 'admin/users', 'AdminController@users');
        $this->add('POST', 'admin/validate', 'AdminController@validateUser');
        $this->add('POST', 'admin/delete', 'AdminController@deleteUser');
        $this->add('POST', 'admin/promote', 'AdminController@promoteUser');
        $this->add('POST', 'admin/demote', 'AdminController@demoteUser');
        $this->add('GET', 'admin/stats', 'AdminController@stats');
        $this->add('GET', 'admin/profil', 'AdminController@profil');
        $this->add('POST', 'admin/update_profil', 'AdminController@updateProfil');
        
        // ============ PAGES UTILISATEUR ============
        $this->add('GET', 'dashboard', 'DashboardController@index');
        $this->add('GET', 'transactions', 'TransactionController@index');
        $this->add('POST', 'transaction/add', 'TransactionController@add');
        $this->add('POST', 'transaction/delete', 'TransactionController@delete');
        $this->add('GET', 'budget/list', 'BudgetController@list');
        $this->add('GET', 'budget/create', 'BudgetController@createForm');
        $this->add('POST', 'budget/create', 'BudgetController@create');
        $this->add('GET', 'budget/show/(\d+)', 'BudgetController@show');
        $this->add('POST', 'budget/rejoindre', 'BudgetController@rejoindre');
        $this->add('GET', 'categories', 'CategoryController@index');
        $this->add('POST', 'category/create', 'CategoryController@create');
        $this->add('POST', 'category/edit', 'CategoryController@edit');
        $this->add('POST', 'category/delete', 'CategoryController@delete');
        $this->add('GET', 'budget_partage', 'BudgetPartageController@index');
        $this->add('POST', 'budget_partage/create', 'BudgetPartageController@create');
        $this->add('POST', 'budget_partage/rejoindre', 'BudgetPartageController@rejoindre');
        $this->add('POST', 'budget_partage/add_contribution', 'BudgetPartageController@addContribution');
        $this->add('GET', 'profil', 'ProfilController@index');
        $this->add('POST', 'profil/update', 'ProfilController@update');
        $this->add('POST', 'profil/changepassword', 'ProfilController@changePassword');
        $this->add('POST', 'profil/toggle_alert', 'ProfilController@toggleAlert');
        $this->add('GET', 'profil/delete_account', 'ProfilController@deleteAccount');
        
        $method = $_SERVER['REQUEST_METHOD'];
        
        foreach($this->routes as $route) {
            $pattern = '#^' . $route['url'] . '$#';
            if($route['method'] === $method && preg_match($pattern, $url, $matches)) {
                array_shift($matches);
                list($controller, $method) = explode('@', $route['handler']);
                
                // Vérification : si pas connecté, rediriger vers login (sauf pages publiques)
                $publicPages = ['HomeController', 'AuthController'];
                if(!in_array($controller, $publicPages) && !isset($_SESSION['user_id'])) {
                    header('Location: ' . BASE_URL . '/auth/login');
                    return;
                }
                
                // Si l'utilisateur est admin et essaie d'accéder à une page utilisateur, rediriger vers admin/users
                $userPages = ['DashboardController', 'TransactionController', 'BudgetController', 'CategoryController', 'BudgetPartageController', 'ProfilController'];
                if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin' && in_array($controller, $userPages)) {
                    header('Location: ' . BASE_URL . '/admin/users');
                    return;
                }
                
                if(class_exists($controller)) {
                    $controller = new $controller();
                    call_user_func_array([$controller, $method], $matches);
                    return;
                } else {
                    echo "Erreur: Classe '$controller' inexistante";
                    return;
                }
            }
        }
        
        // Redirection par défaut
        if(isset($_SESSION['user_id'])) {
            if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
                header('Location: ' . BASE_URL . '/admin/users');
            } else {
                header('Location: ' . BASE_URL . '/dashboard');
            }
        } else {
            header('Location: ' . BASE_URL . '/home');
        }
    }
}