<?php
class HomeController extends Controller {
    
    public function index() {
        // Si l'utilisateur est déjà connecté, rediriger vers dashboard
        if(isset($_SESSION['user_id'])) {
            $this->redirect('dashboard');
        }
        
        // Sinon afficher la page d'accueil
        $this->view('home/index');
    }
}