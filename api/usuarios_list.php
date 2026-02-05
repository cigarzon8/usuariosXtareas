<?php
declare(strict_types=1);
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');
header('Expires: Thu, 01 Jan 1970 00:00:00 GMT');
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../database.php';
$pdo = Database::getConnection();
set_exception_handler(function (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'error' => true,
        'message' => 'Error interno del servidor',
        'details' => $e->getMessage(),
    ]);
    exit;
});


$sql = "
SELECT 
  CONCAT(us.Nombre, ' ', us.Apellido) AS nombre_usuario,
  us.usuario_id,us.Correo
FROM usuarios AS us";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'success' => true,
    'total' => count($resultado),
    'data' => $resultado
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

?>