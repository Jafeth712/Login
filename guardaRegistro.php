<?php
    //Incorporar la conexion a la base de datos
    include 'connection.php';

    $user=$_POST['nombre'];
    $contrasena=md5($_POST['contrasena']);
    $estatus=$_POST['estatus'];
    $tipo_usuario=$_POST['tipo_usuario'];
    $permiso=$_POST['permiso'];

    echo 'Usuario: ' .$user. "<br>";
    echo 'Contraseña: ' .$contrasena. "<br>";
    echo 'Estatus: ' .$estatus. "<br>";
    echo 'Tipo de usuario: ' .$tipo_usuario. "<br>";

    // Preparar la consulta SQL con marcadores
    $stat = $conexion->prepare("INSERT INTO usuarios (User, Pswd, ID_tipo, ID_estatus, ID_permiso) VALUES (?, ?, ?, ?, ?)");


    //Comprobacion de la preparacion de la consulta
    if($stat === false)
    {
        die("Error al preparar la consulta: " . $conexion->error);
    }

    //Vincular los parametros a la consulta preparada (s-string, i-integer, d-double, etc.)
    $stat->bind_param("ssiii", $user, $contrasena, $tipo_usuario, $estatus, $permiso);

    //Ejecutar la consulta
    if($stat -> execute())
    {
        echo "Nuevo registro creado correctamente. Con el ID: " . $stat->insert_id;
    }else{
        echo "Error al ejecutar la consulta: " . $stat->error;
    }
?>