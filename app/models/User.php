<?php
namespace App\Models;
require_once __DIR__ . '/../../core/Model.php';
use Model;

class User extends Model {
    // Return a normalized user record from any role table or null
    public function findByMail($mail) {
        $db = $this->db;
        $sources = [
            ['administrateur', 'idadmin', 'administrateur'],
            ['chercheur', 'idch', 'chercheur'],
            ['technicien', 'idtech', 'technicien'],
            ['responsablefin', 'idresp', 'responsablefin'],
        ];

        foreach ($sources as [$table, $idCol, $roleName]) {
            $sql = sprintf('SELECT * FROM `%s` WHERE mail = ? LIMIT 1', $table);
            $stmt = $db->prepare($sql);
            $stmt->execute([$mail]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
            if ($row) {
                // normalize id key to 'id'
                $id = $row[$idCol] ?? ($row['id'] ?? null);
                return [
                    'id' => $id,
                    'nom' => $row['nom'] ?? '',
                    'prenom' => $row['prenom'] ?? '',
                    'mail' => $row['mail'] ?? '',
                    'password' => $row['password'] ?? '',
                    'role' => $roleName,
                ];
            }
        }

        return null;
    }
}
