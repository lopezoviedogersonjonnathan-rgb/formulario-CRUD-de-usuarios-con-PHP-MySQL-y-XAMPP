<?php
// Este archivo se ejecuta cuando el usuario llena el formulario
// principal (en index.php) y le da clic al botón "Registrar".
// Su trabajo es: recibir los datos que llegaron, y GUARDARLOS
// (insertarlos) en la base de datos.

// "include" significa "copia y pega aquí todo el código de ese
// archivo". Gracias a esto, traemos la variable $conexion ya lista
// y conectada, sin tener que escribir de nuevo todo el código de
// conexión.
include "conexion.php";

// $_POST es una variable especial que YA viene incluida en PHP.
// Funciona como una "bandeja" que contiene TODOS los datos que
// llegaron desde un <form> que usaba method="POST".
// Cada dato dentro de esa bandeja está "etiquetado" con el mismo
// nombre que pusimos en el atributo name="..." de cada <input> del
// HTML. Por eso $_POST['nombre'] trae específicamente lo que el
// usuario escribió en el input que tenía name="nombre".
$nombre = $_POST['nombre'];

// Mismo concepto: traemos lo que el usuario escribió en el input
// de correo (el que tenía name="email" en el HTML).
$email = $_POST['email'];

// Aquí construimos el comando en lenguaje SQL (el idioma que entiende
// la base de datos). Lo guardamos como un texto dentro de una
// variable llamada $sql, todavía SIN ejecutarlo.
//
// INSERT INTO usuarios  -> "inserta DENTRO de la tabla usuarios"
// (nombre, email)       -> "específicamente en estas dos columnas"
// VALUES                -> "los siguientes valores:"
// ('$nombre', '$email') -> "lo que esté guardado en las variables
//                           $nombre y $email"
//
// Nota: el texto (no los números) en SQL siempre debe ir rodeado de
// comillas simples ' '. Como nombre y email son texto (VARCHAR),
// por eso van entre comillas.
$sql = "INSERT INTO usuarios (nombre, email) VALUES ('$nombre', '$email')";

// mysqli_query() es la función que REALMENTE ejecuta el comando SQL
// que armamos arriba. Recibe dos datos: la conexión (el "teléfono"
// ya conectado a la base de datos) y el comando SQL a ejecutar.
//
// Esta función devuelve "verdadero" si todo salió bien, o "falso" si
// algo falló. Por eso la metemos dentro de un "if": para decidir qué
// mensaje mostrar dependiendo de si funcionó o no.
if (mysqli_query($conexion, $sql)) {
    // echo es una función simple de PHP que IMPRIME/muestra texto
    // directamente en la pantalla del navegador.
    echo "Usuario registrado con éxito.";
} else {
    // Si algo falló, mostramos un mensaje de error, junto con el
    // detalle específico que nos da mysqli_error() (por ejemplo,
    // si hay un problema con el formato de los datos).
    echo "Error al registrar: " . mysqli_error($conexion);
}

// Cerramos la conexión a la base de datos. Es buena práctica hacerlo
// explícitamente cuando ya terminamos de usarla, como cuando colgamos
// el teléfono después de una llamada, para no dejar recursos abiertos
// sin necesidad.
mysqli_close($conexion);

?>