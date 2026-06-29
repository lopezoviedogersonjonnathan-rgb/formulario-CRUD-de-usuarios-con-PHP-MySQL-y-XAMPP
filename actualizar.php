<?php
// Este archivo se ejecuta cuando el usuario, estando en editar.php,
// corrige sus datos y le da clic al botón "Actualizar".
// Su trabajo es: recibir los datos nuevos (nombre, email) junto con
// el id del usuario, y REEMPLAZAR los datos viejos por los nuevos
// en la base de datos.

// Traemos la conexión ya lista.
include "conexion.php";

// Aquí usamos $_POST (no $_GET), porque el formulario de editar.php
// tenía method="POST". Los 3 datos (id, nombre, email) viajaron
// juntos, "ocultos", dentro del mismo "sobre cerrado" POST.
//
// Recordemos: el id venía de un <input type="hidden">, así que aunque
// no se veía en pantalla, sí viajó junto con los demás datos del
// formulario.
$id = $_POST['id'];
$nombre = $_POST['nombre'];
$email = $_POST['email'];

// Construimos el comando SQL para actualizar.
// UPDATE usuarios       -> "actualiza/modifica la tabla usuarios..."
// SET                   -> "...y CAMBIA los siguientes valores:"
// nombre = '$nombre'    -> "...la columna nombre ahora va a valer lo
//                            que esté en la variable $nombre..."
// email = '$email'      -> "...y la columna email ahora va a valer
//                            lo que esté en $email..."
// WHERE id = $id        -> "...PERO SOLO en la fila donde el id
//                            coincida con el que recibimos"
//
// IMPORTANTE: igual que con el DELETE, el "WHERE" es OBLIGATORIO.
// Si lo olvidáramos, este comando reemplazaría el nombre y correo
// de TODOS los usuarios de la tabla con el mismo dato, borrando la
// información distinta que tenía cada uno.
$sql = "UPDATE usuarios SET nombre = '$nombre', email = '$email' WHERE id = $id";

// Ejecutamos el comando de actualización.
mysqli_query($conexion, $sql);

// Igual que en eliminar.php: después de actualizar, redirigimos
// automáticamente al usuario de vuelta a index.php, para que vea
// la tabla con los datos YA actualizados.
header("Location: index.php");

?>