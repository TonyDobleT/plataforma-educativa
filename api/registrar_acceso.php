<?php
header('Content-Type: application/json');
require_once '../config/db.php';

$recursoId = $_POST['recurso_id'] ?? null;

if (!$recursoId) {
    echo json_encode(['error' => 'ID de recurso requerido']);
    exit;
}

$ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';

$stmt = $pdo->prepare("
    INSERT INTO accesos (recurso_id, ip_usuario, user_agent)
    VALUES (?, ?, ?)
");
$stmt->execute([$recursoId, $ip, $userAgent]);

echo json_encode(['success' => true]);
?>