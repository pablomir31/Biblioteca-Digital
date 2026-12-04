<?php

    // Datos de conexión
    $servidor = "localhost";
    // En caso de usar otro puerto es necesario:
    // $puerto = "";
    $basedatos = "biblioteca";
    $usuario = "root";
    $contrasena = "";

    try{
        $conexion = new PDO(
            // incluir en caso de usar un puerto diferente: port=$puerto;
            "mysql:host=$servidor;dbname=$basedatos;charset=utf8mb4",
            $usuario,
            $contrasena
        );

        // Confguramos manejo de errores
        $conexion->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );

    }catch(PDOException $e){
        die("Error al conectar con la base de datos.");
    }