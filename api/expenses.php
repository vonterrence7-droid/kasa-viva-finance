<?php
require __DIR__ . '/../auth_api.php';
require __DIR__ . '/../db.php';
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

function uide() { return 'exp_' . bin2hex(random_bytes(8)); }

if ($method === 'GET') {
    $stmt = $pdo->query('SELECT * FROM expenses ORDER BY fecha DESC, updated_at DESC');
    echo json_encode($stmt->fetchAll());
    exit;
}

if ($method === 'POST') {
    $body = json_decode(file_get_contents('php://input'), true) ?? [];
    if (empty($body['proveedor'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Falta el proveedor']);
        exit;
    }
    $id = $body['id'] ?? uide();
    $projectId = !empty($body['projectId']) ? $body['projectId'] : null;
    $stmt = $pdo->prepare('INSERT INTO expenses (id, project_id, proveedor, categoria, monto, fecha, notas, created_by, created_at)
        VALUES (?,?,?,?,?,?,?,?,?)
        ON DUPLICATE KEY UPDATE project_id=VALUES(project_id), proveedor=VALUES(proveedor), categoria=VALUES(categoria),
        monto=VALUES(monto), fecha=VALUES(fecha), notas=VALUES(notas)');
    $stmt->execute([
        $id,
        $projectId,
        $body['proveedor'],
        $body['categoria'] ?? '',
        $body['monto'] ?? 0,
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
    $stmt = $pdo->prepare('DELETE FROM expenses WHERE id = ?');
    $stmt->execute([$id]);
    echo json_encode(['success' => true]);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Método no permitido']);
