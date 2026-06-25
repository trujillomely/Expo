<?php

require_once ROOT_PATH . '/app/config/database.php';

class Policy {

    private $conn;
    private $table = 'policy';

    public function __construct(){
        $database = new Database();
        $this->conn = $database->connect();
    }

   public function getAll(){

        $query = "
            SELECT
                p.*,
                CONCAT(u.username, ' ', u.lastname) AS user_name,
                ic.name AS insurance_company_name,
                it.name AS insurance_type_name
    
            FROM policy p
    
            LEFT JOIN user u
                ON p.id_user = u.id
    
            LEFT JOIN insurance_company ic
                ON p.id_insurance_company = ic.id_insurance_company
    
            LEFT JOIN insurance_type it
                ON p.id_insurance_type = it.id_insurance_type
    
            ORDER BY p.id_policy DESC
        ";
    
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
    
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($id){

        $query = "
            SELECT *
            FROM {$this->table}
            WHERE id_policy = :id
            LIMIT 1
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}