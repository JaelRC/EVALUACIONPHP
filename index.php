<?php

  $host = 'localhost';
  $dbname = 'gestion_usuarios';
  $username = "root";
  $password = "";

  try{

    $conexion = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);

    if($_SERVER["REQUEST_METHOD"] == "POST"){

      $nombre = $_POST["nombre"];
      $correo = $_POST["email"];

      $sql = "INSERT INTO usuarios (nombre, correo) VALUES (:nombre, :correo)";
      $resultados = $conexion->prepare($sql);
      $resultados->execute([":nombre" => $nombre, ":correo" => $correo]);

      header("Location: index.php");
    }
    
    $resultados = $conexion->query("SELECT * FROM usuarios");
    $usuarios = $resultados->fetchAll();

  } catch(PDOException $error){
    echo "Error: " . $error->getMessage();
  }

  require "index.view.php"
?>