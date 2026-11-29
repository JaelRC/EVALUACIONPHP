<?php

  $host = 'localhost';
  $dbname = 'gestion_usuarios';
  $username = "root";
  $password = "";

  try{

    $conexion = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);

    if(isset($_GET["id"])){
      $id = $_GET["id"];
 
      $sql = "SELECT * FROM usuarios WHERE id = :id";
      $resultados = $conexion->prepare($sql);
      $resultados->execute([":id" => $id]);

      $usuario = $resultados->fetch();
      
      if($_SERVER["REQUEST_METHOD"] == "POST"){

        $nombre = $_POST["nombre"];
        $correo = $_POST["email"];

        $sql = "UPDATE usuarios SET nombre = :nombre, correo = :correo WHERE id = :id";
        $resultados = $conexion->prepare($sql);

        $resultados->execute([
          ":nombre" => $nombre,
          ":correo" => $correo,
          ":id" => $id
        ]);

        header("Location: index.php");

      }

    } else{
      echo "Usuario no encontrado.";
    }

  } catch(PDOException $error){
    echo "Error: " . $error->getMessage();
  }

  require "editar.view.php"
?>