<?php
include("includes/funciones.php");

// Capturar parámetros GET
$titulo = isset($_GET['titulo']) ? limpiarDatos($_GET['titulo']) : "";
$genero = isset($_GET['genero']) ? limpiarDatos($_GET['genero']) : "";
$disponibilidad = isset($_GET['disponibilidad']) ? limpiarDatos($_GET['disponibilidad']) : "todos";

// Array para resultados
$resultados = [];

// Filtrado de libros
foreach ($_SESSION['libros'] as $libro){
  $coincide = true;

  // Filtro por título 
  if (!empty($titulo)) {
    if (stripos($libro['titulo'], $titulo) === false){
      $coincide = false;
    }
  }

  // Filtro por género
  if (!empty($genero)){
    if ($libro['genero'] !== $genero){
      $coincide = false;
    }
  }

  // Filtro por disponibilidad 
  if ($disponibilidad === "disponible" && !$libro['disponible']) {
    $coincide = false;
  }
  if ($disponibilidad === "no_disponible" && $libro['disponible']) {
    $coincide = false;
  }

  // Si cumple todos los filtros, agregar al resultado
  if($coincide) {
    $resultados[] = $libro;
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Buscar y Filtrar Lirbros</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
  <h2>Buscar / Filtrar libros</h2>
  <form method="GET" action="buscar.php">
<!-- Búsqueda por titulo -->
 <label>Título:</label>
 <input type="text" name="titulo" value="<?php echo $titulo; ?>"><br>

 <!-- Filtro por género -->
  <label>Género:</label>
  <select name="genero">
    <option value="">-- Todos --</option>
    <option <?php if($genero=="Ficción") echo "selected"; ?>>Ficción</option>
    <option <?php if($genero=="No Ficción") echo "selected"; ?>>No Ficción</option>
    <option <?php if($genero=="Ciencia") echo "selected"; ?>>Ciencia</option>
    <option <?php if($genero=="Historia") echo "selected"; ?>>Historia</option>
    <option <?php if($genero=="Romance") echo "selected"; ?>>Romance</option>
    <option <?php if($genero=="Fantasía") echo "selected"; ?>>Fantasía</option>
  </select><br>

  <!-- Filtro por disponibilidad -->
   <label>Disponibilidad:</label>
   <div class="radio-group">
   <input type="radio" name="disponibilidad" value="todos" <?php if($disponibilidad=="todos") echo "checked"; ?>> Todos
   <input type="radio" name="disponibilidad" value="disponibles" <?php if($disponibilidad=="disponibles") echo "checked"; ?>> Disponibles
   <input type="radio" name="disponibilidad" value="no_disponibles" <?php if($disponibilidad=="no_disponibles") echo "checked"; ?>> No disponibles
   </div>
   <br><br>

   <input type="submit" value="Buscar">
   <br><br>
   <a href="index.php">
    <button type="button">Regresar al inicio</button>
   </a>
</form>

<h3>Resultados:</h3>
<?php
if (count($resultados) > 0) {
  echo "<p>Se encontraron " . count($resultados) . " libros.</p>";
  mostrarTablaLibros($resultados);
} else {
  echo "<p>No hay resultados.</p>";
}
?>
</body>
</html>