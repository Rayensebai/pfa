<?php
namespace App\Controllers\Api;
require_once __DIR__ . '/../../../core/Controller.php';
require_once __DIR__ . '/../../../core/helpers.php';
use Controller;

class UtilisateursController extends Controller {
    protected function json($data, $status = 200) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }

    public function dispatch() {
        $m = $_SERVER['REQUEST_METHOD'];
        if ($m === 'GET') return $this->index();
        if ($m === 'POST') return $this->store();
        if ($m === 'DELETE') return $this->destroy();
        return $this->json(['error'=>'Method not supported'], 405);
    }

    public function index() {
        $db = \Database::getInstance();
        $sql = '(SELECT idadmin AS id, nom, prenom, mail, "administrateur" AS role FROM administrateur) UNION ALL (SELECT idch AS id, nom, prenom, mail, "chercheur" AS role FROM chercheur) UNION ALL (SELECT idtech AS id, nom, prenom, mail, "technicien" AS role FROM technicien) UNION ALL (SELECT idresp AS id, nom, prenom, mail, "responsablefin" AS role FROM responsablefin) ORDER BY nom, prenom';
        $stmt = $db->query($sql);
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        return $this->json($rows);
    }

    public function store() {
        $body = json_decode(file_get_contents('php://input'), true) ?? [];
        $nom = trim($body['nom'] ?? '');
        $prenom = trim($body['prenom'] ?? '');
        $mail = trim($body['mail'] ?? '');
        $password = trim($body['password'] ?? 'labsys2024');
        $role = normalizeRole(trim($body['role'] ?? ''));
        $specialite = trim($body['specialite'] ?? '');
        $grade = trim($body['grade'] ?? '');
        $validRoles = ['chercheur','administrateur','technicien','responsablefin'];
        if (!$nom || !$prenom || !$mail || !in_array($role, $validRoles)) return $this->json(['error'=>'Données invalides.'], 400);
        if ($role === 'chercheur' && (!$specialite || !$grade)) return $this->json(['error'=>'La spécialité et le grade sont requis pour un chercheur.'], 400);
        $table = roleTableName($role);
        $idCol = roleIdColumn($role);
        if (!$table || !$idCol) return $this->json(['error'=>'Rôle invalide.'], 400);
        $db = \Database::getInstance();
        // check existing
        $checkSql = [
            'administrateur' => 'SELECT idadmin FROM administrateur WHERE mail = ?',
            'chercheur'      => 'SELECT idch FROM chercheur WHERE mail = ?',
            'technicien'     => 'SELECT idtech FROM technicien WHERE mail = ?',
            'responsablefin' => 'SELECT idresp FROM responsablefin WHERE mail = ?',
        ];
        foreach ($checkSql as $sql) {
            $p = $db->prepare($sql);
            $p->execute([$mail]);
            if ($p->fetch()) return $this->json(['error'=>'Email déjà utilisé.'], 409);
        }

        $newId = nextTableIdPDO($db, $table, $idCol);
        if ($role === 'chercheur') {
            $ins = $db->prepare(sprintf('INSERT INTO %s (%s, nom, prenom, mail, specialite, grade, password) VALUES (?,?,?,?,?,?,?)', $table, $idCol));
            $ins->execute([$newId, $nom, $prenom, $mail, $specialite, $grade, $password]);
        } else {
            $ins = $db->prepare(sprintf('INSERT INTO %s (%s, nom, prenom, mail, password) VALUES (?,?,?,?,?)', $table, $idCol));
            $ins->execute([$newId, $nom, $prenom, $mail, $password]);
        }
        return $this->json(['success'=>true,'id'=>$newId]);
    }

    public function destroy() {
        $id = (int)($_GET['id'] ?? 0);
        $role = normalizeRole(trim($_GET['role'] ?? ''));
        if (!$id || !$role) return $this->json(['error'=>'ID et rôle requis.'], 400);
        $table = roleTableName($role);
        $idCol = roleIdColumn($role);
        if (!$table || !$idCol) return $this->json(['error'=>'Rôle invalide.'], 400);
        $db = \Database::getInstance();
        $db->beginTransaction();
        $cleanupMap = [
            'administrateur' => ['DELETE FROM salaire WHERE idadmin = ?'],
            'chercheur' => ['DELETE FROM publication WHERE idch = ?', 'DELETE FROM reservation WHERE idch = ?', 'DELETE FROM salaire WHERE idch = ?', 'DELETE FROM travailler WHERE idch = ?'],
            'technicien' => ['DELETE FROM intervention WHERE idtech = ?', 'DELETE FROM reservation WHERE idtech = ?', 'DELETE FROM salaire WHERE idtech = ?'],
            'responsablefin' => ['DELETE FROM budget WHERE idresp = ?', 'DELETE FROM salaire WHERE idresp = ?'],
        ];
        foreach ($cleanupMap[$role] ?? [] as $sql) {
            $s = $db->prepare($sql);
            $s->execute([$id]);
        }
        $del = $db->prepare(sprintf('DELETE FROM %s WHERE %s = ?', $table, $idCol));
        $del->execute([$id]);
        $db->commit();
        return $this->json(['success'=>true]);
    }
}
