<?php
namespace App\Controllers\Api;
require_once __DIR__ . '/../../../core/Controller.php';
require_once __DIR__ . '/../../models/User.php';
use Controller;
use App\Models\User;

class ProjetsController extends Controller {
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

        $sql = 'SELECT p.idpr AS id, p.nom, p.type, p.date_debut, p.date_fin,
                 GROUP_CONCAT(DISTINCT CONCAT(c.prenom, " ", c.nom) ORDER BY c.nom SEPARATOR ", ") AS chercheur_nom
                FROM projet p
                LEFT JOIN travailler t ON t.idpr = p.idpr
                LEFT JOIN chercheur c ON c.idch = t.idch';
        $params = [];
        if ($chercheur_id) {
            $sql .= ' WHERE t.idch = ?';
            $params[] = $chercheur_id;
        }
        $sql .= ' GROUP BY p.idpr, p.nom, p.type, p.date_debut, p.date_fin ORDER BY p.date_debut DESC';

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        return $this->json($rows);
    }

    public function store() {
        $action = trim($_GET['action'] ?? 'create');
        $body = json_decode(file_get_contents('php://input'), true) ?? [];
        $db = \Database::getInstance();

        if ($action === 'enroll') {
            $projet_id = (int)($body['projet_id'] ?? 0);
            $chercheur_id = (int)($body['chercheur_id'] ?? 0);
            if (!$projet_id || !$chercheur_id) return $this->json(['error'=>'projet_id et chercheur_id requis.'], 400);

            $check = $db->prepare('SELECT idpr FROM projet WHERE idpr = ?');
            $check->execute([$projet_id]);
            if (!$check->fetch()) return $this->json(['error'=>'Projet introuvable.'], 404);

            $checkC = $db->prepare('SELECT idch FROM chercheur WHERE idch = ?');
            $checkC->execute([$chercheur_id]);
            if (!$checkC->fetch()) return $this->json(['error'=>'Chercheur introuvable.'], 404);

            $checkLink = $db->prepare('SELECT idch FROM travailler WHERE idch = ? AND idpr = ?');
            $checkLink->execute([$chercheur_id, $projet_id]);
            if ($checkLink->fetch()) return $this->json(['error'=>'Déjà inscrit à ce projet.'], 409);

            $insert = $db->prepare('INSERT INTO travailler (idch, idpr) VALUES (?, ?)');
            $insert->execute([$chercheur_id, $projet_id]);
            return $this->json(['success'=>true]);
        }

        $nom = trim($body['nom'] ?? '');
        $type = trim($body['type'] ?? '');
        $date_debut = trim($body['date_debut'] ?? '');
        $date_fin = trim($body['date_fin'] ?? '');
        $chercheur_id = (int)($body['chercheur_id'] ?? 0);

        if (!$nom || !$type || !$date_debut || !$date_fin) return $this->json(['error'=>'Champs requis manquants.'], 400);

        try {
            $db->beginTransaction();
            // get next id (fallback to auto-increment if not present)
            $stmt = $db->query('SELECT MAX(idpr) as m FROM projet');
            $max = $stmt->fetch(\PDO::FETCH_ASSOC)['m'] ?? 0;
            $newId = (int)$max + 1;
            $ins = $db->prepare('INSERT INTO projet (idpr, nom, type, date_debut, date_fin) VALUES (?,?,?,?,?)');
            $ins->execute([$newId, $nom, $type, $date_debut, $date_fin]);

            if ($chercheur_id) {
                $link = $db->prepare('INSERT INTO travailler (idch, idpr) VALUES (?, ?)');
                $link->execute([$chercheur_id, $newId]);
            }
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
        if (!$id) return $this->json(['error'=>'ID requis.'], 400);

        $nom = trim($body['nom'] ?? '');
        $type = trim($body['type'] ?? '');
        $date_debut = trim($body['date_debut'] ?? '');
        $date_fin = trim($body['date_fin'] ?? '');
        $chercheur_id = (int)($body['chercheur_id'] ?? 0);

        $db = \Database::getInstance();
        try {
            $db->beginTransaction();
            $stmt = $db->prepare('UPDATE projet SET nom=?, type=?, date_debut=?, date_fin=? WHERE idpr=?');
            $stmt->execute([$nom, $type, $date_debut, $date_fin, $id]);

            if ($chercheur_id) {
                $db->prepare('DELETE FROM travailler WHERE idpr = ?')->execute([$id]);
                $link = $db->prepare('INSERT INTO travailler (idch, idpr) VALUES (?, ?)');
                $link->execute([$chercheur_id, $id]);
            }

            $db->commit();
            return $this->json(['success'=>true]);
        } catch (\Exception $e) {
            $db->rollBack();
            return $this->json(['error'=>$e->getMessage()], 500);
        }
    }

    public function destroy() {
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) return $this->json(['error'=>'ID requis.'], 400);
        $db = \Database::getInstance();
        try {
            $db->beginTransaction();
            $cleanup = [
                'DELETE FROM publication WHERE idpr = ?',
                'DELETE FROM budget WHERE idpr = ?',
                'DELETE FROM travailler WHERE idpr = ?',
            ];
            foreach ($cleanup as $sql) {
                $stmt = $db->prepare($sql);
                $stmt->execute([$id]);
            }
            $stmt = $db->prepare('DELETE FROM projet WHERE idpr = ?');
            $stmt->execute([$id]);
            $db->commit();
            return $this->json(['success'=>true]);
        } catch (\Exception $e) {
            $db->rollBack();
            return $this->json(['error'=>$e->getMessage()], 500);
        }
    }
}
