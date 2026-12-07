<?php
require __DIR__ . '/../auth_api.php';
require __DIR__ . '/../db.php';
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

function uidv() { return 'proj_' . bin2hex(random_bytes(8)); }

if ($method === 'GET') {
    $stmt = $pdo->query('SELECT * FROM projects ORDER BY created_at DESC, updated_at DESC');
    echo json_encode($stmt->fetchAll());
    exit;
}

if ($method === 'POST') {
    $body = json_decode(file_get_contents('php://input'), true) ?? [];
    if (empty($body['nombre'])) {
        http_response_code(400);
        echo json_encode(['error' => 'El nombre del proyecto es obligatorio']);
        exit;
    }
    $id = $body['id'] ?? uidv();
    $stmt = $pdo->prepare('INSERT INTO projects (id, nombre, cliente, estado, presupuesto, created_by, created_at)
        VALUES (?,?,?,?,?,?,?)
        ON DUPLICATE KEY UPDATE nombre=VALUES(nombre), cliente=VALUES(cliente), estado=VALUES(estado), presupuesto=VALUES(presupuesto)');
    $stmt->execute([
        $id,
        $body['nombre'],
        $body['cliente'] ?? '',
        $body['estado'] ?? 'Activo',
        isset($body['presupuesto']) && $body['presupuesto'] !== '' ? $body['presupuesto'] : null,
        $body['createdBy'] ?? '',
        $body['createdAt'] ?? date('Y-m-d'),
    ]);
    echo json_encode(['success' => true, 'id' => $id]);
    exit;
}

if ($method === 'DELETE') {
    $id = $_GET['id'] ?? '';
    if (!$id) { http_response_code(400); echo json_encode(['error' => 'Falta el id']); exit; }
    $stmt = $pdo->prepare('DELETE FROM projects WHERE id = ?');
    $stmt->execute([$id]);
    echo json_encode(['success' => true]);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Método no permitido']);
