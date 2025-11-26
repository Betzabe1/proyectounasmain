<?php 

require './conexion.php';

    if($_SERVER['REQUEST_METHOD']==='POST'){
        $nombre = trim($_POST['nombre']);
        $apellidos = trim($_POST['apellidos']);
        $correo = trim($_POST['correo']);
        $telefono = trim($_POST['telefono']);
        $contrasena1 = trim($_POST['contrasena1']);
        $contrasena2 = trim($_POST['contrasena2']);

        if(empty($nombre) || empty($apellidos) || empty($correo) || empty($telefono) || empty($contrasena1) || empty($contrasena2)){
            echo 'vacios';
        }
        if($contrasena1 !== $contrasena2){
            echo 'errorP';
        }
        if(strlen($contrasena1) < 6){
            echo 'errorL';
        }
        $sqlCorreo = "SELECT ID FROM clientes WHERE CORREO = :email";
        $stmtCorreo = $conexion->prepare($sqlCorreo);
        $stmtCorreo->execute([':email' => $correo]);
        $usuarioExistente = $stmtCorreo->fetch();

        if ($usuarioExistente) {
            echo 'errorCorreoE';
        } else {
            $hashPassword = password_hash($contrasena1,PASSWORD_DEFAULT);
        
            $sql = "INSERT INTO clientes (NOMBRE,APELLIDOS,CORREO,TELEFONO,PASS) VALUES (:nombre,:apellidos,:correo,:telefono,:pass)";
    
            $stmt = $conexion->prepare($sql);
            if($stmt->execute([
                ':nombre' => $nombre,
                ':apellidos' => $apellidos,
                ':correo' => $correo,
                ':telefono' => $telefono,
                ':pass' => $hashPassword,
            ])){
                echo 'success';
            }else{
                echo 'error';
            }
        }

       

    }

?>