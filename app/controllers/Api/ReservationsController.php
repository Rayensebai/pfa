<?php
namespace App\Controllers\Api;
require_once __DIR__ . '/../../../core/Controller.php';
use Controller;

class ReservationsController extends Controller {
    protected function json($data, $status = 200) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }

    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        switch ($method) {
            case 'GET': return $this->index();
            case 'POST': return $this->store();
            case 'PUT': return $this->update();
            case 'DELETE': return $this->destroy();
            default: return $this->json(['error'=>'Method not supported'], 405);
        }
    }

    public function index() {
        $db = \Database::getInstance();
        $chercheur_id = isset($_GET['chercheur_id']) ? (int)$_GET['chercheur_id'] : 0;
        $technicien_id = isset($_GET['technicien_id']) ? (int)$_GET['technicien_id'] : 0;

        $sql = 'SELECT r.idres AS id, r.dateres AS date_debut, r.date_fin, r.statut, r.idch AS chercheur_id, r.ideq AS equipement_id, r.idtech AS technicien_id, e.nom AS equipement_nom, CONCAT(u.prenom, " ", u.nom) AS chercheur_nom, CONCAT(t.prenom, " ", t.nom) AS technicien_nom FROM reservation r JOIN equipements e ON e.ideq = r.ideq JOIN chercheur u ON u.idch = r.idch JOIN technicien t ON t.idtech = r.idtech';
        $params = [];
        if ($chercheur_id) {
            $sql .= ' WHERE r.idch = ?';
            $params[] = $chercheur_id;
        } elseif ($technicien_id) {
            $sql .= ' WHERE r.idtech = ?';
            $params[] = $technicien_id;
        }
        $sql .= ' ORDER BY r.dateres DESC';

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        return $this->json($rows);
    }

    public function store() {
        $body = json_decode(file_get_contents('php://input'), true) ?? [];
        $equipement_id = (int)($body['equipement_id'] ?? 0);
        $chercheur_id = (int)($body['chercheur_id'] ?? 0);
        $technicien_id = (int)($body['technicien_id'] ?? 0);
        $date_debut = trim($body['date_debut'] ?? '');
        $date_fin = trim($body['date_fin'] ?? '');

        if (!$equipement_id || !$chercheur_id || !$technicien_id || !$date_debut || !$date_fin) {
            return $this->json(['error'=>'Champs requis manquants.'], 400);
        }

        if (strtotime($date_debut) === false || strtotime($date_fin) === false || strtotime($date_debut) > strtotime($date_fin)) {
            return $this->json(['error'=>'Dates de réservation invalides.'], 400);
        }

        $today = new \DateTimeImmutable('today');
        $startDate = new \DateTimeImmutable($date_debut);
        $endDate = new \DateTimeImmutable($date_fin);
        if ($startDate < $today || $endDate < $today) {
            return $this->json(['error'=>'Impossible de créer une réservation avec une date passée.'], 400);
        }

        $db = \Database::getInstance();
        // check equipment
        $stmt = $db->prepare('SELECT etat FROM equipements WHERE ideq = ? LIMIT 1');
        $stmt->execute([$equipement_id]);
        $equipement = $stmt->fetch(\PDO::FETCH_ASSOC);
        if (!$equipement) return $this->json(['error'=>'Équipement introuvable.'], 404);
        if (strtolower(trim((string)($equipement['etat'] ?? ''))) === 'en panne') {
            return $this->json(['error'=>'Cet équipement est en panne.'], 409);
        }

        // conflict check
        $stmt = $db->prepare("SELECT 1 FROM reservation WHERE ideq = ? AND statut NOT IN ('Annulée', 'Terminée') AND NOT (date_fin < ? OR dateres > ?) LIMIT 1");
        $stmt->execute([$equipement_id, $date_debut, $date_fin]);
        $conflict = $stmt->fetch(\PDO::FETCH_NUM);
        if ($conflict) return $this->json(['error'=>'Cet équipement est déjà réservé sur cette période.'], 409);

        $statut = 'Confirmée';
        try {
            $db->beginTransaction();
            $stmt = $db->query('SELECT MAX(idres) as m FROM reservation');
            $max = $stmt->fetch(\PDO::FETCH_ASSOC)['m'] ?? 0;
            $newId = (int)$max + 1;
            $ins = $db->prepare('INSERT INTO reservation (idres, ideq, idch, idtech, dateres, date_fin, statut) VALUES (?,?,?,?,?,?,?)');
            $ins->execute([$newId, $equipement_id, $chercheur_id, $technicien_id, $date_debut, $date_fin, $statut]);
            $db->commit();
            return $this->json(['success'=>true, 'id'=>$newId]);
        } catch (\Exception $e) {
            $db->rollBack();
            return $this->json(['error'=>$e->getMessage()], 500);
        }
    }

    public function update() {
        $id = (int)($_GET['id'] ?? 0);
        $body = json_decode(file_get_contents('php://input'), true) ?? [];
        $statut = trim($body['statut'] ?? '');
        if (!$id || !$statut) return $this->json(['error'=>'ID et statut requis.'], 400);
        $db = \Database::getInstance();
        try {
            $stmt = $db->prepare('UPDATE reservation SET statut=? WHERE idres=?');
            $stmt->execute([$statut, $id]);
            return $this->json(['success'=>true]);
        } catch (\Exception $e) {
            return $this->json(['error'=>$e->getMessage()], 500);
        }
    }

    public function destroy() {
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) return $this->json(['error'=>'ID requis.'], 400);
        $db = \Database::getInstance();
        try {
            $stmt = $db->prepare('DELETE FROM reservation WHERE idres = ?');
            $stmt->execute([$id]);
            return $this->json(['success'=>true]);
        } catch (\Exception $e) {
            return $this->json(['error'=>$e->getMessage()], 500);
        }
    }
}
