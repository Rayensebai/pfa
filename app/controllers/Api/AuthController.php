<?php
namespace App\Controllers\Api;
require_once __DIR__ . '/../../../core/Controller.php';
require_once __DIR__ . '/../../models/User.php';
use Controller;
use App\Models\User;

class AuthController extends Controller {
    protected function json($data, $status = 200) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }

    public function login() {
        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $mail = $input['mail'] ?? '';
        $pass = $input['password'] ?? '';

        $userModel = new User();
        $row = $userModel->findByMail($mail);
        if (!$row) return $this->json(['success'=>false, 'error'=>'Utilisateur introuvable'], 401);

        $ok = false;
        if (!empty($row['password'])) {
            $hashInfo = password_get_info($row['password']);
            if (!empty($hashInfo['algo'])) {
                $ok = password_verify($pass, $row['password']);
            } else {
                $ok = hash_equals($row['password'], $pass);
            }
        }

        if (!$ok) return $this->json(['success'=>false, 'error'=>'Email ou mot de passe incorrect'], 401);

        // store session
        $_SESSION['labUser'] = [
            'id' => $row['id'],
            'nom' => $row['nom'],
            'prenom' => $row['prenom'],
            'mail' => $row['mail'],
            'role' => $row['role'] ?? 'chercheur'
        ];

        return $this->json(['success'=>true, 'user'=>$_SESSION['labUser']]);
    }

    public function register() {
        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $nom = $input['nom'] ?? '';
        $prenom = $input['prenom'] ?? '';
        $mail = $input['mail'] ?? '';
        $password = $input['password'] ?? '';
        $role = $input['role'] ?? 'chercheur';

        // simple validation
        if (!$mail || !$password) return $this->json(['success'=>false, 'error'=>'Email and password required'], 400);

        // decide table by role
        $table = 'chercheur';
        $idCol = 'idch';
        switch ($role) {
            case 'administrateur': $table='administrateur'; $idCol='idadmin'; break;
            case 'technicien': $table='technicien'; $idCol='idtech'; break;
            case 'responsablefin': $table='responsablefin'; $idCol='idresp'; break;
        }

        $pdo = \Database::getInstance();
        $id = nextTableIdPDO($pdo, $table, $idCol);

        // check existing
        $exists = $pdo->prepare("SELECT 1 FROM `$table` WHERE mail = ? LIMIT 1");
        $exists->execute([$mail]);
        if ($exists->fetch()) return $this->json(['success'=>false, 'error'=>'Email already exists'], 409);

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO `$table` (`$idCol`, nom, prenom, mail, password) VALUES (?, ?, ?, ?, ?)");
        $ok = $stmt->execute([$id, $nom, $prenom, $mail, $hash]);
        if (!$ok) return $this->json(['success'=>false, 'error'=>'DB insert failed'], 500);

        $_SESSION['labUser'] = ['id'=>$id,'nom'=>$nom,'prenom'=>$prenom,'mail'=>$mail,'role'=>$role];
        return $this->json(['success'=>true,'user'=>$_SESSION['labUser']]);
    }
}
