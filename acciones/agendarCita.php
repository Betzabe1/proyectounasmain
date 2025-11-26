<?php
session_start();
header('Content-Type: application/json');
require './conexion.php'; // Conexión a la base de datos

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fecha = trim($_POST['fecha']);
    $hora = trim($_POST['hora']);
    $descripcion = trim($_POST['descripcion']);
    $idServicio = trim($_POST['idServicio']);

    if (empty($fecha) || empty($hora) || empty($descripcion) || empty($idServicio)) {
        echo json_encode(['status' => 'error', 'message' => 'Todos los campos son obligatorios']);
        exit();
    }

    // Verificar si ya existe una cita en la misma fecha y hora
    $sqlCheck = "SELECT COUNT(*) AS total FROM citas WHERE fecha = :fecha AND hora = :hora";
    $stmtCheck = $conexion->prepare($sqlCheck);
    $stmtCheck->execute([':fecha' => $fecha, ':hora' => $hora]);
    $result = $stmtCheck->fetch();

    if ($result['total'] > 0) {
        echo json_encode(['status' => 'conflict', 'message' => 'Horario no disponible']);
        exit();
    }

    $id_cliente = $_SESSION['usuario_id'];

    // Registrar la nueva cita
    $sqlInsert = "INSERT INTO citas (fecha, hora, descripcion,cliente_id,producto_id) VALUES (:fecha, :hora, :descripcion,:idCliente,:idProducto)";
    $stmtInsert = $conexion->prepare($sqlInsert);
    $success = $stmtInsert->execute([
        ':fecha' => $fecha,
        ':hora' => $hora,
        ':descripcion' => $descripcion,
        ':idCliente' => $id_cliente,
        ':idProducto' => $idServicio
    ]);

    if ($success) {
        echo json_encode(['status' => 'success', 'message' => 'Cita registrada']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error al registrar la cita']);
    }
}
?>
