<?php
// ====================================================================
// BLOQUE DE PHP INICIAL: aquí preparamos los datos ANTES de mostrar
// cualquier cosa en pantalla. Esto se ejecuta primero, en silencio,
// y solo después se empieza a dibujar el HTML hacia abajo.
// ====================================================================

// Traemos la conexión a la base de datos ya lista (definida en
// conexion.php), para poder usarla en este archivo.
include "conexion.php";

// SELECT * FROM usuarios significa:
// SELECT  -> "trae..."
// *       -> "...TODAS las columnas (id, nombre, email)..."
// FROM usuarios -> "...de la tabla usuarios"
// O sea: "trae absolutamente todos los datos de todos los usuarios
// que existan en la tabla", sin ningún filtro.
$sql = "SELECT * FROM usuarios";

// Ejecutamos esa consulta. A diferencia de guardar.php (donde solo
// nos importaba si funcionó sí/no), aquí SÍ nos importa el contenido
// que trae, por eso lo guardamos en la variable $resultado. Piensa en
// $resultado como una "caja" con todas las fichas de usuarios que
// vamos a necesitar mostrar una por una más abajo.
$resultado = mysqli_query($conexion, $sql);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de Usuario</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>

    <div class="contenedor">

        <h2>Formulario de Registro de Usuario</h2>

        <form action="guardar.php" method="POST">

            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" placeholder="Ingrese su nombre" required>

            <label for="email">Correo:</label>
            <input type="email" id="email" name="email" placeholder="Ingrese su correo electrónico" required>

            <button type="submit">Registrar</button>

        </form>

        <!-- Tabla que lista todos los usuarios guardados en la base
             de datos. Cada fila se genera de forma automática con
             el bucle PHP que viene mas abajo. -->
        <table>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Accion</th>
            </tr>

            <?php
            // ============================================================
            // BUCLE while: repite el codigo de aqui adentro una y otra
            // vez, MIENTRAS todavia existan usuarios por mostrar.
            //
            // mysqli_fetch_assoc trae UNA sola fila (un usuario) de la
            // variable $resultado, la convierte en un arreglo con
            // compartimentos con nombre (id, nombre, email), y avanza
            // el contador interno para la siguiente vuelta.
            //
            // Cuando ya no quedan mas filas, esa funcion devuelve NULL,
            // que PHP entiende como "falso", y ahi el bucle se detiene
            // solo, sin que nosotros le digamos cuando parar.
            // ============================================================
            while ($fila = mysqli_fetch_assoc($resultado)) {
            ?>

            <tr>
                <td><?php echo $fila['id']; ?></td>
                <td><?php echo $fila['nombre']; ?></td>
                <td><?php echo $fila['email']; ?></td>
                <td>
                    <a href="eliminar.php?id=<?php echo $fila['id']; ?>">Eliminar</a>
                    <a href="editar.php?id=<?php echo $fila['id']; ?>">Editar</a>
                </td>
            </tr>

            <?php
            // Esta llave de cierre termina el bloque que se repite.
            // PHP vuelve arriba, revisa si hay otra fila, y decide si
            // repetir una vez mas o continuar con el resto de la pagina.
            }
            ?>

        </table>

    </div>

</body>
</html>