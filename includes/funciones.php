<?php
// Constantes globales
define("NOMBRE_BIBLIOTECA", "Biblioteca Examen1 ProgramacionIV");
define("MAX_ISBN", 13);
define("MIN_TITULO", 5);
define("MIN_AUTOR", 3);
define("MIN_PAGINAS", 1);
define("MAX_PAGINAS", 5000);

// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// Inicializar libros de ejemplo
if (!isset($_SESSION['libros'])) {
  $_SESSION['libros'] = [
    [
      'isbn' => '9780451524935',
      'titulo' => 'Ejemplo Libro 1',
      'autor' => 'Autor Ejemplo',
      'genero' => 'Ficción',
      'año' => 2020,
      'paginas' => 350,
      'disponible' => true,
      'cantidad' => 5
    ],
    [
      'isbn' => '9783161484100',
      'titulo' => 'Historia Universal',
      'autor' => 'Juan Pérez',
      'genero' => 'Historia',
      'año' => 1999,
      'paginas' => 500,
      'disponible' => false,
      'cantidad' => 2
    ],
    [
       'isbn' => '9781234567897',
       'titulo' => 'Ciencia Moderna',
       'autor' => 'María López',
       'genero' => 'Ciencia',
       'año' => 2015,
       'paginas' => 220,
       'disponible' => true,
       'cantidad' => 3
    ]
  ];
}

// Función para limpiar datos
function limpiarDatos($dato) {
  return htmlspecialchars(trim($dato));
} 

// Función para verificar ISNB único
function isbnUnico($isbn) {
  foreach ($_SESSION['libros'] as $libro) {
    if ($libro['isbn'] === $isbn) {
      return false;
    }
  }
  return true;
}

// Función para mostrar tabla de libros
function mostrarTablaLibros($libros) {
  if (count($libros) === 0) {
    echo "<p>No hay libros registrados.</p>";
    return;
  }
  echo "<table border='1'>";
  echo "<tr><th>ISBN</th><th>Título</th><th>Autor</th><th>Género</th><th>Año</th><th>Páginas</th><th>Disponible</th><th>Cantidad</th><th>Acción</th></tr>";
  foreach ($libros as $index => $libro) {
    echo "<tr>";
    echo "<td>{$libro['isbn']}</td>";
    echo "<td>{$libro['titulo']}</td>";
    echo "<td>{$libro['autor']}</td>";
    echo "<td>{$libro['genero']}</td>";
    echo "<td>{$libro['año']}</td>";
    echo "<td>{$libro['paginas']}</td>";
    echo "<td>" . ($libro['disponible'] ? "Sí" : "No") . "</td>";
    echo "<td>{$libro['cantidad']}</td>";
    echo "<td><a href='index.php?cambiar={$index}'>Cambiar disponibilidad</a></td>";
    echo "</tr>";
}
echo "</table>";
}
?>