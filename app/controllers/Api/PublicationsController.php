<?php
namespace App\Controllers\Api;
require_once __DIR__ . '/../../../core/Controller.php';
use Controller;

class PublicationsController extends Controller {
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
            case 'DELETE': return $this->destroy();
            default: return $this->json(['error'=>'Method not supported'], 405);
        }
    }

    public function index() {
        $db = \Database::getInstance();
        $chercheur_id = isset($_GET['chercheur_id']) ? (int)$_GET['chercheur_id'] : 0;

        $sql = 'SELECT pb.idpub AS id, pb.titre, pb.type_publication AS type, pb.datepub AS date_pub, pb.idpr AS projet_id, pb.idch AS chercheur_id, p.nom AS projet_nom, CONCAT(u.prenom, " ", u.nom) AS chercheur_nom FROM publication pb LEFT JOIN projet p ON p.idpr = pb.idpr LEFT JOIN chercheur u ON u.idch = pb.idch';
        $params = [];
        if ($chercheur_id) {
            $sql .= ' WHERE pb.idch = ?';
            $params[] = $chercheur_id;
        }
        $sql .= ' ORDER BY pb.datepub DESC';

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        return $this->json($rows);
    }

    public function store() {
        $body = json_decode(file_get_contents('php://input'), true) ?? [];
        $titre = trim($body['titre'] ?? '');
        $type = trim($body['type'] ?? '');
        $date_pub = trim($body['date_pub'] ?? '');
        $projet_id = (int)($body['projet_id'] ?? 0);
        $chercheur_id = (int)($body['chercheur_id'] ?? 0);

        if (!$titre || !$type || !$date_pub) return $this->json(['error'=>'Champs requis manquants.'], 400);

        $db = \Database::getInstance();
        try {
            // compute next id
            $stmt = $db->query('SELECT MAX(idpub) as m FROM publication');
            $max = $stmt->fetch(\PDO::FETCH_ASSOC)['m'] ?? 0;
            $newId = (int)$max + 1;
            $ins = $db->prepare('INSERT INTO publication (idpub, titre, type_publication, datepub, idpr, idch) VALUES (?,?,?,?,?,?)');
            $ins->execute([$newId, $titre, $type, $date_pub, $projet_id, $chercheur_id]);
            return $this->json(['success'=>true, 'id'=>$newId]);
        } catch (\Exception $e) {
            return $this->json(['error'=>$e->getMessage()], 500);
        }
    }

    public function destroy() {
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) return $this->json(['error'=>'ID requis.'], 400);
        $db = \Database::getInstance();
        try {
            $stmt = $db->prepare('DELETE FROM publication WHERE idpub = ?');
            $stmt->execute([$id]);
            return $this->json(['success'=>true]);
        } catch (\Exception $e) {
            return $this->json(['error'=>$e->getMessage()], 500);
        }
    }
}
