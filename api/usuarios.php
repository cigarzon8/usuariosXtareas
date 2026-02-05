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
$usuarioId = filter_input(INPUT_GET, 'usuario_id', FILTER_VALIDATE_INT);

if (!$usuarioId || $usuarioId <= 0) {
    http_response_code(400);
    echo json_encode([
        'error' => true,
        'message' => 'Parámetro usuario_id inválido',
    ]);
    exit;
}


$sql = "
SELECT 
  CONCAT(us.Nombre, ' ', us.Apellido) AS nombre_usuario,
  us.usuario_id,
  us_pro.proyecto_id,
  us_pro.tarifa_id,
  pro.Nombre AS nombre_proyecto,
  tar.Valor AS valor,
  tar.Titulo AS tareas_nombre
  FROM UsuariosXProyecto AS us_pro
JOIN usuarios AS us ON us_pro.usuario_id = us.usuario_id
JOIN proyectos AS pro ON pro.proyecto_id = us_pro.proyecto_id
JOIN tarifas AS tar ON tar.tarifa_id = us_pro.tarifa_id
WHERE us_pro.usuario_id = :usuario_id
";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':usuario_id', $usuarioId, PDO::PARAM_INT);
$stmt->execute();

$resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'success' => true,
    'usuario_id' => $usuarioId,
    'total' => count($resultado),
    'data' => $resultado
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

?>