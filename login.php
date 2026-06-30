<?php
// ====================================================================
// login.php
// Este archivo muestra el formulario visual de INICIO DE SESIÓN.
// Su único trabajo es mostrar las casillas de usuario y contraseña,
// y un botón para enviar esos datos hacia verificar_login.php.
// NO verifica nada por sí mismo — eso lo hace verificar_login.php.
// ====================================================================

// session_start() es una función OBLIGATORIA que debe ir al
// principio de CUALQUIER archivo PHP que quiera usar sesiones.
// Una "sesión" es como una memoria temporal que PHP guarda en el
// servidor mientras el usuario navega por la página — nos permite
// recordar que alguien ya inició sesión, sin pedirle la contraseña
// en cada página que visite.
// Sin session_start(), PHP no puede leer ni escribir datos de sesión.
session_start();

// Si el usuario YA inició sesión previamente (es decir, si la
// variable de sesión 'usuario' ya existe y tiene un valor),
// no tiene sentido mostrarle el login de nuevo — lo redirigimos
// directamente al formulario principal (index.php).
// Esto evita que alguien que ya inició sesión vea el login de nuevo
// si regresa a esta página con el botón "atrás" del navegador.
if (isset($_SESSION['usuario'])) {

    // isset() es una función de PHP que verifica si una variable
    // existe Y tiene un valor (no está vacía ni indefinida).
    // $_SESSION['usuario'] es la variable de sesión que vamos a
    // crear en verificar_login.php cuando el login sea exitoso.
    header("Location: index.php");

    // exit() detiene el resto del código inmediatamente después
    // de redirigir — buena práctica obligatoria tras header().
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión</title>
    <link rel="stylesheet" href="./style.css">
</head>

<body>

    <div class="contenedor">

        <h2>Iniciar sesión</h2>

        <!-- Los datos van hacia verificar_login.php, que es el
             archivo que realmente compara usuario y contraseña
             contra la base de datos. method="POST" para que
             la contraseña NO se vea en la URL. -->
        <form action="verificar_login.php" method="POST">

            <label for="usuario">Usuario:</label>

            <!-- Campo de texto normal para el nombre de usuario. -->
            <input type="text"
                   id="usuario"
                   name="usuario"
                   placeholder="Ingrese su usuario"
                   required>

            <label for="contrasena">Contraseña:</label>

            <!-- type="password" oculta los caracteres con puntitos
                 mientras el usuario escribe, para que nadie espíe
                 la contraseña mirando la pantalla. -->
            <input type="password"
                   id="contrasena"
                   name="contrasena"
                   placeholder="Ingrese su contraseña"
                   required>

            <!-- Botón que envía los datos del formulario hacia
                 verificar_login.php usando method="POST". -->
            <button type="submit">Iniciar sesión</button>

        </form>

        <!-- Link para que el usuario que NO tiene cuenta pueda
             ir a registrarse sin tener que escribir la URL. -->
        <p>¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>

        <?php
        // ============================================================
        // Mostrando mensajes de error o éxito según lo que llegue
        // en la URL (datos GET enviados desde otros archivos).
        //
        // isset($_GET['error']) verifica si llegó un código de error
        // en la URL (por ejemplo: login.php?error=1).
        // ============================================================
        if (isset($_GET['error'])) {

            // Si el código de error es "1", significa que el usuario
            // o la contraseña estaban incorrectos (lo definimos así
            // en verificar_login.php que creamos en el siguiente paso).
            if ($_GET['error'] == 1) {
                // Mostramos el mensaje de error en rojo para que sea
                // visible y claro para el usuario.
                echo "<p style='color:red;'>Usuario o contraseña incorrectos. Intenta de nuevo.</p>";
            }
        }

        // Si llegó un parámetro "registro=exitoso" en la URL
        // (lo mandamos desde guardar_cuenta.php al registrarse bien),
        // mostramos un mensaje de bienvenida/confirmación en verde.
        if (isset($_GET['registro']) && $_GET['registro'] == 'exitoso') {
            echo "<p style='color:green;'>Cuenta creada exitosamente. Ya puedes iniciar sesión.</p>";
        }
        ?>

    </div>

</body>
</html>