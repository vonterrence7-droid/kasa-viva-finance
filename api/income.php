<?php
require __DIR__ . '/../auth_api.php';
require __DIR__ . '/../db.php';
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

function uidi() { return 'inc_' . bin2hex(random_bytes(8)); }

if ($method === 'GET') {
    $stmt = $pdo->query('SELECT * FROM income ORDER BY fecha DESC, updated_at DESC');
    echo json_encode($stmt->fetchAll());
    exit;
}

if ($method === 'POST') {
    $body = json_decode(file_get_contents('php://input'), true) ?? [];
    if (empty($body['cliente']) || empty($body['projectId']) || empty($body['monto'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Falta el cliente, el proyecto o el monto']);
        exit;
    }
    $id = $body['id'] ?? uidi();
    $stmt = $pdo->prepare('INSERT INTO income (id, project_id, cliente, monto, fecha, notas, created_by, created_at)
        VALUES (?,?,?,?,?,?,?,?)
        ON DUPLICATE KEY UPDATE project_id=VALUES(project_id), cliente=VALUES(cliente), monto=VALUES(monto), fecha=VALUES(fecha), notas=VALUES(notas)');
    $stmt->execute([
        $id,
        $body['projectId'],
        $body['cliente'],
        $body['monto'],
        $body['fecha'] ?? date('Y-m-d'),
        $body['notas'] ?? '',
        $body['createdBy'] ?? '',
        $body['createdAt'] ?? date('Y-m-d'),
    ]);
    echo json_encode(['success' => true, 'id' => $id]);
    exit;
}

if ($method === 'DELETE') {
    $id = $_GET['id'] ?? '';
    if (!$id) { http_response_code(400); echo json_encode(['error' => 'Falta el id']); exit; }
    $stmt = $pdo->prepare('DELETE FROM income WHERE id = ?');
    $stmt->execute([$id]);
    echo json_encode(['success' => true]);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Método no permitido']);
