<?php
namespace App\Controllers\Api;
require_once __DIR__ . '/../../../core/Controller.php';
use Controller;

class EquipementsController extends Controller {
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
            case 'PUT': return $this->update();
            case 'DELETE': return $this->destroy();
            default: return $this->json(['error'=>'Method not supported'], 405);
        }
    }

    public function index() {
        $db = \Database::getInstance();
        $stmt = $db->query('SELECT ideq AS id, nom, etat, date_acquisition, cout FROM equipements ORDER BY nom');
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        return $this->json($rows);
    }

    public function store() {
        $body = json_decode(file_get_contents('php://input'), true) ?? [];
        $nom = trim($body['nom'] ?? '');
        $etat = trim($body['etat'] ?? 'Disponible');
        $date_acquisition = trim($body['date_acquisition'] ?? '');
        $cout = (float)($body['cout'] ?? 0);
        if (!$nom) return $this->json(['error'=>'Nom requis.'], 400);
        $db = \Database::getInstance();
        $newId = nextTableIdPDO($db, 'equipements', 'ideq');
        $ins = $db->prepare('INSERT INTO equipements (ideq, nom, etat, date_acquisition, cout) VALUES (?,?,?,?,?)');
        $ins->execute([$newId, $nom, $etat, $date_acquisition, $cout]);
        return $this->json(['success'=>true,'id'=>$newId]);
    }

    public function update() {
        $id = (int)($_GET['id'] ?? 0);
        $body = json_decode(file_get_contents('php://input'), true) ?? [];
        if (!$id) return $this->json(['error'=>'ID requis.'], 400);
        $nom = trim($body['nom'] ?? '');
        $etat = trim($body['etat'] ?? '');
        $date_acq = trim($body['date_acquisition'] ?? '');
        $cout = (float)($body['cout'] ?? 0);
        $db = \Database::getInstance();
        $stmt = $db->prepare('UPDATE equipements SET nom=?, etat=?, date_acquisition=?, cout=? WHERE ideq=?');
        $stmt->execute([$nom, $etat, $date_acq, $cout, $id]);
        return $this->json(['success'=>true]);
    }

    public function destroy() {
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) return $this->json(['error'=>'ID requis.'], 400);
        $db = \Database::getInstance();
        $stmt = $db->prepare('DELETE FROM equipements WHERE ideq = ?');
        $stmt->execute([$id]);
        return $this->json(['success'=>true]);
    }
}
