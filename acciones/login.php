<?php


if ($_SERVER['REQUEST_METHOD'] === "POST") {
    session_start();

    require './conexion.php';
    $email = trim($_POST['correoLogin']);
    $password = trim($_POST['contrasenaLogin']);


    if (empty($email) || empty($password)) {
        echo 'vacios';
        exit();
    }

    $sql = "SELECT PASS,ID,NOMBRE,APELLIDOS FROM clientes WHERE CORREO = :correo";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([':correo' => $email]);
    $usuario = $stmt->fetch();

    if($usuario){
        if (password_verify($password, $usuario['PASS'])) {
            $_SESSION['usuario_id'] = $usuario['ID'];
            $_SESSION['usuario_nombre'] = $usuario['NOMBRE'];
            $_SESSION['usuario_apellidos'] = $usuario['APELLIDOS'];
            $_SESSION['usuario_correo'] = $email;
    
            echo 'sessionI';
            exit();
        } else {
            echo 'errorI';
            exit();
        }
    }else{
        echo 'errorC';
        exit();
    }
}

?>