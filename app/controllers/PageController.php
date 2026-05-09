<?php
namespace App\Controllers;
require_once __DIR__ . '/../../core/Controller.php';
use Controller;

class PageController extends Controller {
    public function acceuil() {
        $this->render('pages/acceuil');
    }

    public function signup() {
        $this->render('pages/signup');
    }
}
