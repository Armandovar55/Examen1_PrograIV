<?php
include("includes/funciones.php"); // Importa las funciones y constantes
?>
<!DOCTYPE html>
<html>
  <head>
    <title>Registrar Libro</title>
    <link rel="stylesheet" href="css/estilos.css">
  </head>
  <body>
    <h2>Registrar nuevo libro</h2>
    <form action="procesar_registro.php" method="post">
       ISBN: <input type="text" name="isbn" maxlength="<?php echo MAX_ISBN; ?>" required><br>
       Título: <input type="text" name="titulo" required><br>
       Autor: <input type="text" name="autor" required><br>
       Género:
       <select name="genero">
        <option>Ficción</option>
        <option>No Ficción</option>
        <option>Ciencia</option>
        <option>Historia</option>
        <option>Romance</option>
        <option>Fantasía</option>
      </select><br>
       Año: <input type="number" name="año" min="1900" max="2024" required><br>
       Páginas: <input type="number" name="paginas" min="<?php echo MIN_PAGINAS; ?>" max="<?php echo MAX_PAGINAS; ?>" required><br>
       Disponible: <label><input type="checkbox" name="disponible">Sí</label><br>
       Cantidad: <input type="number" name="cantidad" min="1" required><br>
        <input type="submit" value="Registrar">
        <br><br>
        <a href="index.php">
          <button type="button">Regresar al inicio</button>
        </a>
    </form>
  </body>
</html>