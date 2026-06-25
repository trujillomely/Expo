<?php

// Detectar entorno automáticamente
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

if ($host === 'localhost' || strpos($host, '127.0.0.1') !== false) {
    define('URL', 'http://localhost/CorredoresSeguros/');
} else {
    // Hostinger: raíz del dominio
    define('URL', '/');
}

define('APP_NAME', 'Arco Seguros');
