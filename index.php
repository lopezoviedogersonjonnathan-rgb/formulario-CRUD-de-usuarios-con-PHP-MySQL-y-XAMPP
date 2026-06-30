<?php
// ====================================================================
// PROTECCIÓN DE SESIÓN - Va SIEMPRE al principio, antes de todo
// ====================================================================

// session_start() es obligatorio en cualquier archivo que quiera
// leer o escribir variables de sesión. Sin esta línea, PHP no
// puede acceder a $_SESSION y no sabrá si el usuario ya inició
// sesión o no. Debe ir ANTES de cualquier HTML o echo.
session_start();

// isset() verifica si una variable existe y tiene valor.
// El signo "!" significa "NO". Entonces esto se lee:
// "SI la variable $_SESSION['usuario'] NO existe..."
// ...significa que nadie ha iniciado sesión todavía, o que
// la sesión ya expiró/fue destruida.
if (!isset($_SESSION['usuario'])) {

    // Si no hay sesión activa, redirigimos al login.
    // El usuario NO puede ver el contenido de esta página
    // sin haber iniciado sesión primero.
    header("Location: login.php");

    // exit() obligatorio después de header() — detiene el
    // resto del código inmediatamente.
    exit();
}

// ====================================================================
// BLOQUE DE PHP: preparamos los datos ANTES de mostrar el HTML
// ====================================================================

// Traemos la conexión a la base de datos ya lista.
include "conexion.php";

// SELECT * FROM usuarios significa:
// SELECT  -> "trae..."
// *       -> "...TODAS las columnas (id, nombre, email)..."
// FROM usuarios -> "...de la tabla usuarios"
$sql = "SELECT * FROM usuarios";

// Ejecutamos la consulta y guardamos el resultado en $resultado,
// que será una "caja" con todas las fichas de usuarios para
// mostrar una por una más abajo con el bucle while.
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

        <!-- Mostramos un mensaje de bienvenida personalizado usando
             el nombre de usuario guardado en la sesión.
             $_SESSION['usuario'] contiene el nombre del usuario que
             inició sesión (lo guardamos en verificar_login.php). -->
        <p>Bienvenido, <strong><?php echo $_SESSION['usuario']; ?></strong>
        | <a href="cerrar_sesion.php">Cerrar sesión</a></p>

        <form action="guardar.php" method="POST">

            <label for="nombre">Nombre:</label>
            <input type="text"
                   id="nombre"
                   name="nombre"
                   placeholder="Ingrese su nombre"
                   required>

            <label for="email">Correo:</label>
            <input type="email"
                   id="email"
                   name="email"
                   placeholder="Ingrese su correo electrónico"
                   required>

            <button type="submit">Registrar</button>

        </form>

        <table>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Accion</th>
            </tr>

            <?php
            // Bucle while: repite el bloque de código una y otra
            // vez mientras existan usuarios por mostrar.
            // mysqli_fetch_assoc saca UNA fila por vuelta del bucle,
            // y cuando ya no quedan más, devuelve NULL y el bucle
            // se detiene automáticamente.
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
            // Cierre del bucle while. PHP vuelve arriba, revisa
            // si hay otra fila, y decide si repetir o continuar.
            }
            ?>

        </table>

    </div>

</body>
</html>