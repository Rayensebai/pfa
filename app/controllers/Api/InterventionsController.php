<?php
namespace App\Controllers\Api;
require_once __DIR__ . '/../../../core/Controller.php';
use Controller;

class InterventionsController extends Controller {
    protected function json($data, $status = 200) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }

    public function dispatch() {
        $m = $_SERVER['REQUEST_METHOD'];
        switch ($m) {
            case 'GET': return $this->index();
            case 'POST': return $this->store();
            case 'DELETE': return $this->destroy();
            default: return $this->json(['error'=>'Method not supported'], 405);
        }
    }

    public function index() {
        $db = \Database::getInstance();
        $technicienId = (int)($_GET['technicien_id'] ?? 0);
        $sql = 'SELECT i.idint AS id, i.date_int AS date, i.description, i.idtech, e.nom AS equipement_nom, CONCAT(t.prenom," ",t.nom) AS technicien_nom FROM intervention i JOIN equipements e ON e.ideq = i.ideq JOIN technicien t ON t.idtech = i.idtech';
        $params = [];
        if ($technicienId > 0) {
            $sql .= ' WHERE i.idtech = ?';
            $params[] = $technicienId;
        }
        $sql .= ' ORDER BY i.date_int DESC';
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        return $this->json($rows);
    }

    public function store() {
        $body = json_decode(file_get_contents('php://input'), true) ?? [];
        $equipement_id = (int)($body['equipement_id'] ?? 0);
        $technicien_id = (int)($body['technicien_id'] ?? 0);
        $date = trim($body['date'] ?? ($body['date_inter'] ?? ''));
        $desc = trim($body['description'] ?? '');
        if (!$equipement_id || !$technicien_id || !$date) return $this->json(['error'=>'Champs requis manquants.'], 400);
        $db = \Database::getInstance();
        $newId = nextTableIdPDO($db, 'intervention', 'idint');
        $ins = $db->prepare('INSERT INTO intervention (idint, ideq, idtech, date_int, description) VALUES (?,?,?,?,?)');
        $ins->execute([$newId, $equipement_id, $technicien_id, $date, $desc]);
        return $this->json(['success'=>true,'id'=>$newId]);
    }

    public function destroy() {
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) return $this->json(['error'=>'ID requis.'], 400);
        $db = \Database::getInstance();
        $stmt = $db->prepare('DELETE FROM intervention WHERE idint = ?');
        $stmt->execute([$id]);
        return $this->json(['success'=>true]);
    }
}
