<?php
// Este archivo se ejecuta cuando el usuario le da clic al link
// "Editar" de alguna fila de la tabla en index.php.
// Su trabajo es: buscar los datos ACTUALES de un usuario específico,
// y mostrarlos en un formulario YA RELLENADO, listo para que el
// usuario los corrija si quiere.

// Traemos la conexión ya lista.
include "conexion.php";

// Igual que en eliminar.php: traemos el id del usuario que viene
// pegado en la URL (editar.php?id=2, por ejemplo), usando $_GET
// porque llegó por un link <a>, no por un formulario POST.
$id = $_GET['id'];

// SELECT * FROM usuarios WHERE id = $id significa:
// "trae TODAS las columnas, de la tabla usuarios, PERO SOLO la fila
// donde el id coincida con el que recibimos".
// Como el id es único (es la llave primaria), esta consulta siempre
// va a traer máximo UNA sola fila.
$sql = "SELECT * FROM usuarios WHERE id = $id";

// Ejecutamos la consulta y guardamos el resultado.
$resultado = mysqli_query($conexion, $sql);

// Como sabemos que va a venir solo UN usuario (no varios), no
// necesitamos un bucle "while" como en index.php. Simplemente
// sacamos esa única "ficha" una sola vez, y la guardamos en la
// variable $usuario (en singular).
$usuario = mysqli_fetch_assoc($resultado);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>

    <div class="contenedor">

        <h2>Editar Usuario</h2>

        <!-- Este formulario NO manda los datos a guardar.php (ese es
             para crear usuarios NUEVOS con INSERT). Aquí los datos
             van hacia actualizar.php, que va a ejecutar un UPDATE
             en vez de un INSERT. -->
        <form action="actualizar.php" method="POST">

            <!-- type="hidden" crea un campo que NO se ve en pantalla,
                 pero SÍ se manda junto con el resto del formulario.
                 Lo necesitamos porque actualizar.php debe saber CUÁL
                 usuario específico modificar (para el WHERE del
                 UPDATE), pero el id no es un dato que el usuario deba
                 ver ni editar manualmente.
                 value="<?php echo $usuario['id']; ?>" -> aquí metemos
                 el id real de este usuario dentro del campo oculto. -->
            <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">

            <label for="nombre">Nombre:</label>

            <!-- Aquí está la diferencia clave con el formulario de
                 index.php: en vez de "placeholder" (texto fantasma
                 vacío), usamos "value" con el dato REAL que ya tiene
                 este usuario guardado. Así, cuando la página cargue,
                 la casilla ya muestra, por ejemplo, "Yeyo" escrito,
                 listo para editar o dejar igual. -->
            <input type="text" id="nombre" name="nombre" value="<?php echo $usuario['nombre']; ?>" required>

            <label for="email">Correo:</label>

            <!-- Mismo concepto para el correo: se precarga con el
                 dato real que ya tiene este usuario en la base de
                 datos. -->
            <input type="email" id="email" name="email" value="<?php echo $usuario['email']; ?>" required>

            <button type="submit">Actualizar</button>

        </form>

    </div>

</body>
</html>