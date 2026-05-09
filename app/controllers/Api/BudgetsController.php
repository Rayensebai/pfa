<?php
namespace App\Controllers\Api;
require_once __DIR__ . '/../../../core/Controller.php';
use Controller;

class BudgetsController extends Controller {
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
        return $this->json(['error'=>'Method not supported'], 405);
    }

    public function index() {
        $db = \Database::getInstance();
        $chercheur_id = isset($_GET['chercheur_id']) ? (int)$_GET['chercheur_id'] : 0;
        $idresp = isset($_GET['idresp']) ? (int)$_GET['idresp'] : 0;
        $projet_id = isset($_GET['projet_id']) ? (int)$_GET['projet_id'] : 0;

        $sql = 'SELECT b.idbudget AS id, b.montant, b.datebudget, b.type_budget, b.idresp, b.idpr, p.nom AS projet_nom, GROUP_CONCAT(DISTINCT CONCAT(c.prenom," ",c.nom) ORDER BY c.nom SEPARATOR ", ") AS chercheur_nom, CONCAT(r.prenom," ",r.nom) AS responsable_nom, COALESCE(d.montant_depense,0) AS montant_depense FROM budget b JOIN projet p ON p.idpr = b.idpr LEFT JOIN travailler t ON t.idpr = p.idpr LEFT JOIN chercheur c ON c.idch = t.idch LEFT JOIN responsablefin r ON r.idresp = b.idresp LEFT JOIN (SELECT idbudget, SUM(montant) AS montant_depense FROM budget GROUP BY idbudget) d ON d.idbudget = b.idbudget';
        $params = [];
        if ($chercheur_id) { $sql .= ' WHERE t.idch = ?'; $params[] = $chercheur_id; }
        elseif ($idresp) { $sql .= ' WHERE b.idresp = ?'; $params[] = $idresp; }
        elseif ($projet_id) { $sql .= ' WHERE b.idpr = ?'; $params[] = $projet_id; }
        $sql .= ' GROUP BY b.idbudget, b.montant, b.datebudget, b.type_budget, b.idresp, b.idpr, p.nom, r.prenom, r.nom, d.montant_depense ORDER BY b.datebudget DESC';

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        return $this->json($rows);
    }

    public function store() {
        $body = json_decode(file_get_contents('php://input'), true) ?? [];
        $projet_id = (int)($body['projet_id'] ?? 0);
        $montant = (float)($body['montant'] ?? ($body['montant_alloue'] ?? 0));
        $datebudget = trim($body['datebudget'] ?? date('Y-m-d'));
        $type_budget = trim($body['type_budget'] ?? '');
        $idresp = (int)($body['idresp'] ?? 0);
        if (!$projet_id || !$montant || !$idresp) return $this->json(['error'=>'Champs requis manquants.'], 400);
        $db = \Database::getInstance();
        $newId = nextTableIdPDO($db, 'budget', 'idbudget');
        $ins = $db->prepare('INSERT INTO budget (idbudget, montant, datebudget, type_budget, idresp, idpr) VALUES (?,?,?,?,?,?)');
        $ins->execute([$newId, $montant, $datebudget, $type_budget, $idresp, $projet_id]);
        return $this->json(['success'=>true,'id'=>$newId]);
    }
}
