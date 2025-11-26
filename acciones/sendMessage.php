<?php

require './conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $comentario = trim($_POST['comentario'] ?? ''); // Evitar errores si no se envía 'comentario'

    if (empty($comentario)) {
        echo 'errorP';
        exit; // Termina la ejecución para evitar continuar
    }

    $sql = "INSERT INTO comentarios (COMENTARIO) VALUES (:comentario)";
    $stmt = $conexion->prepare($sql);

    if ($stmt->execute([':comentario' => $comentario])) {
        echo 'success';
        exit;
    }else{
        echo 'errorM';
        exit;
    }
}
