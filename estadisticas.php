<?php
include("includes/funciones.php");

// Variables de cálculo 
$totalLibros = count($_SESSION['libros']);
$totalDisponibles = 0;
$totalNoDisponibles = 0;
$totalPaginas = 0;
$totalInventario = 0;
$minAño = PHP_INT_MAX;
$maxAño = 0;
$generos = [];

// Recorrer libros para calcular estadísticas 
foreach ($_SESSION['libros'] as $libro) {
  // Disponibilidad
  if($libro['disponible']){
    $totalDisponibles++;
  }else{
    $totalNoDisponibles++;
  }

  // Año más antiguo y más reciente
  if ($libro['año'] < $minAño) {
    $minAño = $libro['año'];
  }
  if ($libro['año'] > $maxAño) {
    $maxAño = $libro['año'];
  }

  // Páginas totales
  $totalPaginas += $libro['paginas'];

  // Inventario total
  $totalInventario += $libro['cantidad'];

  // Contar géneros
  if (!isset($generos[$libro['genero']])){
    $generos[$libro['genero']] = 0;
  }
  $generos[$libro['genero']]++;
}

// Calcular porcentaje de disponibilidad
$porcentajeDisponibles = $totalLibros > 0 ? ($totalDisponibles / $totalLibros) * 100 : 0;

// Promedio de págians 
$promedioPaginas = $totalLibros > 0 ? $totalPaginas / $totalLibros : 0;

// Género más popular 
$generoPopular = "N/A";
if (!empty($generos)) {
  $maxGenero = max($generos);
  foreach ($generos as $gen => $cant) {
    if ($cant === $maxGenero) {
      $generoPopular = $gen;
      break;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Estadísticas de la Biblioteca</title>
  <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
  <h2>Estadísticas del sistema</h2>
  <div class="estadisticas">
  <ul>
    <li>Total de libros: <?php echo $totalLibros; ?></li>
        <li>Total disponibles: <?php echo $totalDisponibles; ?></li>
        <li>Total no disponibles: <?php echo $totalNoDisponibles; ?></li>
        <li>Porcentaje de disponibilidad: <?php echo number_format($porcentajeDisponibles, 2); ?>%</li>
        <li>Libro más antiguo: <?php echo $minAño; ?></li>
        <li>Libro más reciente: <?php echo $maxAño; ?></li>
        <li>Género más popular: <?php echo $generoPopular; ?></li>
        <li>Total de páginas: <?php echo $totalPaginas; ?></li>
        <li>Promedio de páginas por libro: <?php echo number_format($promedioPaginas, 2); ?></li>
        <li>Inventario total: <?php echo $totalInventario; ?></li>
  </ul>

  <a href="index.php">
    <button type="button">Volver al Dashboard</button>
  </a>
  </div>
</body>
</html>