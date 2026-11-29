<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Document</title>
</head>
<body>
  <h1>Gestión de Usuarios</h1>
  <form action="index.php" method="POST">
    <input type="text" name="nombre" placeholder="Nombre" >
    <input type="email" name="email" placeholder="Correo" >
    <button type="submit">Agregar Usuario</button>
  </form>

  <h2>Lista de Usuarios</h2>
  <table>
    <tr>
      <th>ID</th>
      <th>Nombre</th>
      <th>Correo</th>
      <th>Acciones</th>
    </tr>
    <?php foreach($usuarios as $usuario){ ?>
      <tr>
        <td><?php echo $usuario["id"] ?></td>
        <td><?php echo $usuario["nombre"] ?></td>
        <td><?php echo $usuario["correo"] ?></td>
        <td>
          <a href="editar.php?id=<?php echo $usuario["id"] ?>">Editar</a>
          <a href="eliminar.php?id=<?php echo $usuario["id"] ?>">Eliminar</a>
        </td>
      </tr>
    <?php } ?>
  </table>
</body>
</html>