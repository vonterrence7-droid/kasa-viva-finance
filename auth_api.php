<?php
if (session_status() === PHP_SESSION_NONE) session_start();

if (empty($_SESSION['kv_auth']) || $_SESSION['kv_auth'] !== true) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'No autorizado. Inicia sesión de nuevo.']);
    exit;
}
