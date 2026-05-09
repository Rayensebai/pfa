<?php
namespace App\Controllers;
require_once __DIR__ . '/../../core/Controller.php';
use Controller;

class DashboardController extends Controller {
    public function index() {
        // minimal protection
        if (empty($_SESSION['labUser'])) {
            $this->redirect(url('login'));
        }
        $user = $_SESSION['labUser'];
        // render role-specific dashboard view
        $role = $user['role'] ?? 'chercheur';
        switch ($role) {
            case 'administrateur':
                $this->render('dashboard/administrateur', ['user'=>$user]);
                break;
            case 'technicien':
                $this->render('dashboard/technicien', ['user'=>$user]);
                break;
            case 'responsablefin':
                $this->render('dashboard/responsablefin', ['user'=>$user]);
                break;
            case 'chercheur':
            default:
                $this->render('dashboard/chercheur', ['user'=>$user]);
                break;
        }
    }
}
