<?php

  $host = 'localhost';
  $dbname = 'gestion_usuarios';
  $username = "root";
  $password = "";

  try{

    $conexion = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);

    if(isset($_GET["id"])){
      $id = $_GET["id"];

      $sql = "DELETE FROM usuarios WHERE id = :id";
      $resultados = $conexion->prepare($sql);
      $resultados->execute([":id" => $id]);
    }

    header("Location: index.php");

  } catch(PDOException $error){
    echo "Error: " . $error->getMessage();
  }
?>