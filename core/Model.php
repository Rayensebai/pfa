<?php
abstract class Model {
    protected $db;
    protected $table;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findByMail($mail) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE mail = ? LIMIT 1");
        $stmt->execute([$mail]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
