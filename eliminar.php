<?php
// Este archivo se ejecuta cuando el usuario le da clic al link
// "Eliminar" de alguna fila de la tabla en index.php.
// Su trabajo es: recibir el id de un usuario específico, y BORRAR
// esa fila de la base de datos.

// Traemos la conexión ya lista.
include "conexion.php";

// $_GET es una variable especial de PHP, parecida a $_POST, pero
// para datos que llegan por la URL (no por un formulario con
// method="POST"). Como el link "Eliminar" en index.php era un <a>
// (no un <form>), el dato del id viaja pegado directamente en la
// URL, así: eliminar.php?id=3
//
// $_GET['id'] saca específicamente ese valor "3" que venía después
// del "id=" en la dirección.
$id = $_GET['id'];

// Construimos el comando SQL para borrar.
// DELETE FROM usuarios -> "borra DE la tabla usuarios..."
// WHERE id = $id        -> "...pero SOLO la fila donde el id sea
//                            igual al que recibimos"
//
// IMPORTANTE: el "WHERE" es OBLIGATORIO aquí. Si lo olvidáramos,
// este comando borraría TODOS los usuarios de la tabla, sin
// excepción, porque le estaríamos diciendo "borra de la tabla
// usuarios" sin especificar cuál fila en particular.
$sql = "DELETE FROM usuarios WHERE id = $id";

// Ejecutamos el comando. Aquí no necesitamos guardar el resultado
// en una variable ni revisarlo con un "if", porque simplemente
// confiamos en que se ejecutó (para un ejercicio de aprendizaje
// esto es suficiente; en un proyecto más avanzado sí se revisaría
// si funcionó o no).
mysqli_query($conexion, $sql);

// header() le manda una instrucción especial al navegador (no es
// texto visible, es una "orden" técnica). 
// "Location: index.php" significa: "navegador, después de esto,
// REDIRIGE automáticamente al usuario hacia la página index.php".
// Así, el usuario ve INMEDIATAMENTE la tabla actualizada (sin el
// usuario que acaba de eliminar), en lugar de quedarse viendo una
// pantalla en blanco de este archivo eliminar.php.
header("Location: index.php");

?>