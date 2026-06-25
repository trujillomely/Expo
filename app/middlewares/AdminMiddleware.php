<?php

// Verificar que haya sesión activa
if (!isset($_SESSION['id_user'])) {
    header('Location: ?url=login');
    exit;
}

// Verificar que el rol sea admin (role_id = 1)
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    http_response_code(403);
    require_once ROOT_PATH . '/app/views/errors/404.php';
    exit;
}
