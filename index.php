<?php
include("includes/funciones.php");

// Cambiar disponibilidad con operador ternario
if (isset($_GET['cambiar'])) {
  $i = (int)$_GET['cambiar'];
  $_SESSION['libros'][$i]['disponible'] = $_SESSION['libros'][$i]['disponible'] ? false : true;
  echo "<p>Disponibilidad cambiada correctamente.</p>";
}
?>
<!DOCTYPE html>
<html>
  <head>
    <title><?php echo NOMBRE_BIBLIOTECA; ?></title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
  <h1><?php echo NOMBRE_BIBLIOTECA; ?></h1>
  <nav>
    <a href="index.php">Inicio</a> |
    <a href="registrar.php">Registrar libro</a> |
    <a href="buscar.php">Buscar/Filtrar libros</a> |
    <a href="estadisticas.php">Estadísticas</a> |
    <a href="index.php?salir=1">Salir</a>
</nav>
<h2>Libros registrados</h2>
<?php mostrarTablaLibros($_SESSION['libros']);?>
</html>
</body>
