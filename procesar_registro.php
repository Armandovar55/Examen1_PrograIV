<?php
include("includes/funciones.php");

// Verificar si se envió el formulario 
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
  // Limpiar y capturar datos
  $isbn       = limpiarDatos($_POST['isbn']);
  $titulo     = limpiarDatos($_POST['titulo']);
  $autor      = limpiarDatos($_POST['autor']);
  $genero     = limpiarDatos($_POST['genero']);
  $año        = (int)$_POST['año'];
  $paginas    = (int)$_POST['paginas'];
  $disponible = isset($_POST['disponible']) ? true : false;
  $cantidad   = (int)$_POST['cantidad'];

  // Array para almacenar errores 
  $errores = [];

  // Validaciones
  if (empty($isbn) || strlen($isbn) > MAX_ISBN || !ctype_digit($isbn)){
    $errores[] = "El ISBN debe ser numérico y máximo " . MAX_ISBN . " caracteres.";
  } elseif (!isbnUnico($isbn)){
    $errores[] = "El ISBN ya existe en la biblioteca.";
  }

  if (empty($titulo) || strlen($titulo) < MIN_TITULO) {
        $errores[] = "El título es obligatorio y debe tener al menos " . MIN_TITULO . " caracteres.";
    }

    if (empty($autor) || strlen($autor) < MIN_AUTOR) {
        $errores[] = "El autor es obligatorio y debe tener al menos " . MIN_AUTOR . " caracteres.";
    }

    if ($año < 1900 || $año > 2024) {
        $errores[] = "El año debe estar entre 1900 y 2024.";
    }

    if ($paginas < MIN_PAGINAS || $paginas > MAX_PAGINAS) {
        $errores[] = "El número de páginas debe estar entre " . MIN_PAGINAS . " y " . MAX_PAGINAS . ".";
    }

    if ($cantidad < 1) {
        $errores[] = "La cantidad en inventario debe ser al menos 1.";
    }

    // Mostrar errores si existen
    if (!empty($errores)) {
      echo "<h2>Errores en el registro</h2>";
      echo "<ul>";
      foreach ($errores as $error) {
        echo "<li>$error</li>";
      }
      echo "</ul>";
      echo "<a href='registrar.php'>Volver al formulario</a>";
    }else {
      // Si no hay errores, guardar el libro en sesión
      $nuevoLibro = [
            'isbn' => $isbn,
            'titulo' => $titulo,
            'autor' => $autor,
            'genero' => $genero,
            'año' => $año,
            'paginas' => $paginas,
            'disponible' => $disponible,
            'cantidad' => $cantidad
      ];

      // Insertar libro en el arreglo multidimensional 
      array_push($_SESSION['libros'], $nuevoLibro);

     
    }
} else {
  echo "<p>No se recibió información del formulario.</p>";
  exit;
}
?> 
// Confirmación
      <!DOCTYPE html>
      <html lang="en">
      <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Confirmación</title>
        <link rel="stylesheet" href="css/estilos.css">
      </head>
      <body>
        <div class='mensaje-exito'>
        <h2>Libro registrado exitosamente </h2>
        <p><strong>Título:</strong> <?php echo $titulo; ?></p>
        <a href='index.php'><button type='button'>Volver al inicio</button></a>
        </div>
      </body>
      </html>
      