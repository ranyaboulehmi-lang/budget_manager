<?php
class Controller {
    protected function view($view, $data = [], $useLayout = true) {
        extract($data);
        
        // Pages qui ne doivent PAS utiliser le layout
        $pagesWithoutLayout = [
            'home/index',
            'auth/login', 
            'auth/register'
        ];
        
        if(in_array($view, $pagesWithoutLayout) || $useLayout === false) {
            require_once ROOT . "/views/$view.php";
            return;
        }
        
        // Pour les autres pages, utiliser le layout
        if(file_exists(ROOT . "/views/layouts/header.php")) {
            require_once ROOT . "/views/layouts/header.php";
        }
        if(file_exists(ROOT . "/views/$view.php")) {
            require_once ROOT . "/views/$view.php";
        }
        if(file_exists(ROOT . "/views/layouts/footer.php")) {
            require_once ROOT . "/views/layouts/footer.php";
        }
    }
    
    protected function redirect($url) {
        header("Location: " . BASE_URL . "/" . ltrim($url, '/'));
        exit;
    }
    
    protected function isLoggedIn() {
        if(!isset($_SESSION['user_id'])) {
            $this->redirect('auth/login');
        }
    }
    
    protected function isAdmin() {
        $this->isLoggedIn();
        if($_SESSION['role'] !== 'admin') {
            $_SESSION['error'] = "⛔ Accès refusé ! Zone administrateur.";
            $this->redirect('dashboard');
        }
    }
}