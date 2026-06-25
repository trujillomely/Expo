<?php

require_once ROOT_PATH . '/app/config/database.php';

class PolicyCoverage {

    private $conn;
    private $table = 'policy_coverage';

    public function __construct(){
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function getAll(){

        $query = "
            SELECT
                pc.*,
                p.policy_number

            FROM policy_coverage pc

            LEFT JOIN policy p
                ON pc.id_policy = p.id_policy

            ORDER BY pc.id_policy_coverage DESC
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($id){

        $query = "
            SELECT *
            FROM {$this->table}
            WHERE id_policy_coverage = :id
            LIMIT 1
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}