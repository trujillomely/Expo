<?php

require_once ROOT_PATH . '/app/config/database.php';

class User {

    private $conn;
    private $table = 'user';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    /* ==========================
       CONSULTAS BÁSICAS
    ========================== */

    public function getAll() {
        $query = "SELECT * FROM {$this->table}";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getActiveUsers() {
        $query = "SELECT * FROM {$this->table} WHERE status = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($id) {
        $query = "SELECT * FROM {$this->table} WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findByEmail($email) {

        $query = "
            SELECT
                u.*,
                r.id_role AS role_id,
                r.name AS role_name
            FROM user u
            INNER JOIN role r
                ON u.id_role = r.id_role
            WHERE u.email = :email
            AND u.status = 1
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findByDpi($dpi) {
        $query = "SELECT * FROM {$this->table} WHERE dpi = :dpi";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':dpi', $dpi);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /* ==========================
       CREAR USUARIO
    ========================== */

    public function create($data) {

    $passwordHash = password_hash(
        $data['password'],
        PASSWORD_DEFAULT
    );

    $query = "
        INSERT INTO user
        (
            id_address,
            id_role,
            dpi,
            username,
            lastname,
            email,
            phone,
            birth_date,
            genre,
            password_hash,
            avatar_url,
            status
        )
        VALUES
        (
            :id_address,
            :id_role,
            :dpi,
            :username,
            :lastname,
            :email,
            :phone,
            :birth_date,
            :genre,
            :password_hash,
            :avatar_url,
            1
        )
    ";

    $stmt = $this->conn->prepare($query);

    return $stmt->execute([
        ':id_address'    => $data['id_address'] ?? null,
        ':id_role'       => $data['id_role'],
        ':dpi'           => $data['dpi'],
        ':username'      => $data['username'],
        ':lastname'      => $data['lastname'],
        ':email'         => $data['email'],
        ':phone'         => $data['phone'] ?? null,
        ':birth_date'    => $data['birth_date'] ?? null,
        ':genre'         => $data['genre'] ?? null,
        ':password_hash' => $passwordHash,
        ':avatar_url'    => $data['avatar_url'] ?? null
    ]);
}

    /* ==========================
       ACTUALIZAR USUARIO
    ========================== */

    public function update($id, $data) {

    $query = "
        UPDATE user
        SET
            id_address = :id_address,
            id_role = :id_role,
            dpi = :dpi,
            username = :username,
            lastname = :lastname,
            email = :email,
            phone = :phone,
            birth_date = :birth_date,
            genre = :genre,
            avatar_url = :avatar_url,
            updated_at = CURRENT_TIMESTAMP
        WHERE id = :id
    ";

    $stmt = $this->conn->prepare($query);

    return $stmt->execute([
        ':id'         => $id,
        ':id_address' => $data['id_address'] ?? null,
        ':id_role'    => $data['id_role'],
        ':dpi'        => $data['dpi'],
        ':username'   => $data['username'],
        ':lastname'   => $data['lastname'],
        ':email'      => $data['email'],
        ':phone'      => $data['phone'] ?? null,
        ':birth_date' => $data['birth_date'] ?? null,
        ':genre'      => $data['genre'] ?? null,
        ':avatar_url' => $data['avatar_url'] ?? null
    ]);
}

    /* ==========================
       CAMBIAR CONTRASEÑA
    ========================== */

    public function updatePassword($id, $passwordHash) {

        $query = "
            UPDATE {$this->table}
            SET
                password_hash = :password_hash,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = :id
        ";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':id' => $id,
            ':password_hash' => $passwordHash
        ]);
    }

    /* ==========================
       CAMBIAR FOTO DE PERFIL
    ========================== */

    public function updateAvatar($id, $avatarUrl) {

        $query = "
            UPDATE {$this->table}
            SET
                avatar_url = :avatar_url,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = :id
        ";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':id' => $id,
            ':avatar_url' => $avatarUrl
        ]);
    }

    /* ==========================
       ELIMINACIÓN LÓGICA
    ========================== */

    public function deactivate($id) {

        $query = "
            UPDATE {$this->table}
            SET
                status = 0,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = :id
        ";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':id' => $id
        ]);
    }

    public function activate($id) {

        $query = "
            UPDATE {$this->table}
            SET
                status = 1,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = :id
        ";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':id' => $id
        ]);
    }

    /* ==========================
       ELIMINACIÓN FÍSICA
    ========================== */

    public function delete($id) {

        $query = "DELETE FROM {$this->table} WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':id' => $id
        ]);
    }

    /* ==========================
       VALIDACIONES
    ========================== */

    public function emailExists($email) {

        $query = "
            SELECT COUNT(*) as total
            FROM {$this->table}
            WHERE email = :email
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC)['total'] > 0;
    }

    public function dpiExists($dpi) {

        $query = "
            SELECT COUNT(*) as total
            FROM {$this->table}
            WHERE dpi = :dpi
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':dpi', $dpi);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC)['total'] > 0;
    }

    /* ==========================
       CONSULTAS INTERESANTES
    ========================== */

    public function countUsers() {

        $query = "SELECT COUNT(*) as total FROM {$this->table}";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function countUsersByRole($roleId) {

        $query = "
            SELECT COUNT(*) as total
            FROM {$this->table}
            WHERE id_role = :roleId
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':roleId', $roleId);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getUsersWithRole() {

        $query = "
            SELECT
                u.*,
                r.name AS role_name
            FROM user u
            INNER JOIN role r
                ON u.id_role = r.id_role
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRecentUsers($limit = 10) {

        $query = "
            SELECT *
            FROM {$this->table}
            ORDER BY created_at DESC
            LIMIT :limit
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}