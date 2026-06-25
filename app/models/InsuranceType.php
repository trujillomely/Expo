<?php

require_once ROOT_PATH . '/app/config/database.php';

class InsuranceType {

    private $conn;
    private $table = 'insurance_type';

    public function __construct(){
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function getAll(){
        $query = "
            SELECT
                it.*,
                ic.name AS category_name
            FROM insurance_type it
            LEFT JOIN insurance_category ic
                ON it.id_insurance_category = ic.id_insurance_category
            ORDER BY it.name
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($id){
        $query = "SELECT * FROM {$this->table} WHERE id_insurance_type = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
