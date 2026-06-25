<?php

require_once ROOT_PATH . '/app/config/database.php';

class ServiceProvider {

    private $conn;
    private $table = 'service_provider';

    public function __construct(){
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function getAll(){
        $query = "
            SELECT
                sp.*,
                a.phone AS address_phone
            FROM service_provider sp
            LEFT JOIN address a
                ON sp.id_address = a.id_address
            ORDER BY sp.name
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($id){
        $query = "SELECT * FROM {$this->table} WHERE id_service_provider = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
