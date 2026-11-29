<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Document</title>
</head>
<body>
  <h1>Editar Usuario</h1>
  <form action="editar.php?id=<?php echo $usuario["id"] ?>" method="POST">
    <input type="text" name="nombre" value="<?php echo $usuario["nombre"] ?>">
    <input type="email" name="email" value="<?php echo $usuario["correo"] ?>">
    <button type="submit">Actualizar Usuario</button>
  </form>

  <p>
    <a href="index.php">Volver a la lista</a>
  </p>
</body>
</html>