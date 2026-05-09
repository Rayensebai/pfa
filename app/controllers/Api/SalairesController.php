<?php
namespace App\Controllers\Api;
require_once __DIR__ . '/../../../core/Controller.php';
require_once __DIR__ . '/../../../core/helpers.php';
use Controller;

class SalairesController extends Controller {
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
        $employe_id = isset($_GET['employe_id']) ? (int)$_GET['employe_id'] : 0;
        $sql = 'SELECT s.idsal AS id, s.montant, s.mois, s.annee, s.idresp, s.idch, s.idtech, s.idadmin, CONCAT(r.prenom," ",r.nom) AS responsable_nom, COALESCE(CONCAT(ch.prenom," ",ch.nom), CONCAT(te.prenom," ",te.nom), CONCAT(ad.prenom," ",ad.nom)) AS employe_nom, CASE WHEN s.idch IS NOT NULL THEN "chercheur" WHEN s.idtech IS NOT NULL THEN "technicien" WHEN s.idadmin IS NOT NULL THEN "administrateur" ELSE NULL END AS employe_role FROM salaire s JOIN responsablefin r ON r.idresp = s.idresp LEFT JOIN chercheur ch ON ch.idch = s.idch LEFT JOIN technicien te ON te.idtech = s.idtech LEFT JOIN administrateur ad ON ad.idadmin = s.idadmin';
        $params = [];
        if ($employe_id) { $sql .= ' WHERE s.idch = ? OR s.idtech = ? OR s.idadmin = ?'; $params = [$employe_id, $employe_id, $employe_id]; }
        $sql .= ' ORDER BY s.annee DESC, s.mois DESC';
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        return $this->json($rows);
    }

    public function store() {
        $body = json_decode(file_get_contents('php://input'), true) ?? [];
        $employe_id = (int)($body['employe_id'] ?? 0);
        $responsable_id = (int)($body['responsable_id'] ?? 0);
        $montant = (float)($body['montant'] ?? 0);
        $mois = (int)($body['mois'] ?? 0);
        $annee = (int)($body['annee'] ?? date('Y'));
        $role = normalizeRole(trim($body['role'] ?? $body['employe_role'] ?? ''));
        if (!$employe_id || !$montant || !$mois) return $this->json(['error'=>'Champs requis manquants.'], 400);
        $db = \Database::getInstance();
        if (!$role) {
            $probe = $db->prepare('SELECT idch AS id, "chercheur" AS role FROM chercheur WHERE idch = ? UNION ALL SELECT idtech AS id, "technicien" AS role FROM technicien WHERE idtech = ? UNION ALL SELECT idadmin AS id, "administrateur" AS role FROM administrateur WHERE idadmin = ?');
            $probe->execute([$employe_id, $employe_id, $employe_id]);
            $row = $probe->fetch(\PDO::FETCH_ASSOC);
            $role = $row['role'] ?? '';
        }
        $idch = $idtech = $idadmin = null;
        if ($role === 'chercheur') $idch = $employe_id;
        elseif ($role === 'technicien') $idtech = $employe_id;
        elseif ($role === 'administrateur') $idadmin = $employe_id;
        else return $this->json(['error'=>'Rôle employé invalide.'], 400);
        $newId = nextTableIdPDO($db, 'salaire', 'idsal');
        $ins = $db->prepare('INSERT INTO salaire (idsal, montant, mois, annee, idresp, idch, idtech, idadmin) VALUES (?,?,?,?,?,?,?,?)');
        $ins->execute([$newId, $montant, $mois, $annee, $responsable_id, $idch, $idtech, $idadmin]);
        return $this->json(['success'=>true,'id'=>$newId]);
    }

    public function destroy() {
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) return $this->json(['error'=>'ID requis.'], 400);
        $db = \Database::getInstance();
        $stmt = $db->prepare('DELETE FROM salaire WHERE idsal = ?');
        $stmt->execute([$id]);
        return $this->json(['success'=>true]);
    }
}
