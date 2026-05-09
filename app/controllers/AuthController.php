<?php
namespace App\Controllers;
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/User.php';

use Controller;
use App\Models\User;

class AuthController extends Controller {
    public function login() {
        $this->render('auth/login');
    }

    public function loginPost() {
        $mail = $_POST['mail'] ?? '';
        $pass = $_POST['password'] ?? '';
        $userModel = new User();
        $row = $userModel->findByMail($mail);

        $ok = false;
        if ($row && !empty($row['password'])) {
            $hashInfo = password_get_info($row['password']);
            if (!empty($hashInfo['algo'])) {
                $ok = password_verify($pass, $row['password']);
            } else {
                $ok = hash_equals($row['password'], $pass);
            }
        }

        if ($ok) {
            $_SESSION['labUser'] = [
                'id' => $row['id'],
                'nom' => $row['nom'],
                'prenom' => $row['prenom'],
                'mail' => $row['mail'],
                'role' => $row['role'] ?? 'chercheur'
            ];
            $this->redirect(url(''));
        }

        $_SESSION['flash'] = 'Email ou mot de passe incorrect.';
        $this->redirect(url('login'));
    }
}
