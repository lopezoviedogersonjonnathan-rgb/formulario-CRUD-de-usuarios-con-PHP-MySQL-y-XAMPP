<?php
// ====================================================================
// verificar_login.php
// Este archivo es el CEREBRO del sistema de autenticación.
// Su trabajo es:
// 1. Recibir usuario y contraseña del formulario de login.php
// 2. Buscar ese usuario en la base de datos
// 3. Verificar que la contraseña sea correcta con password_verify()
// 4. Si todo está bien: crear la sesión y entrar al sistema
// 5. Si algo falla: regresar al login con mensaje de error
// ====================================================================

// session_start() va SIEMPRE al principio, antes de todo.
// Sin esto, no podemos crear ni leer variables de sesión.
// Es obligatorio en cualquier archivo que use sesiones.
session_start();

// Traemos la conexión a la base de datos ya lista.
include "conexion.php";

// Recibimos los datos que llegaron desde el formulario de login.php.
// Usamos $_POST porque el formulario tenía method="POST", así la
// contraseña viaja oculta y no se ve en la URL del navegador.
$usuario    = $_POST['usuario'];
$contrasena = $_POST['contrasena'];

// ====================================================================
// PASO 1: Buscar el usuario en la base de datos
// ====================================================================
// Buscamos en la tabla "cuentas" si existe un registro con ese
// nombre de usuario. El WHERE filtra solo la fila de ese usuario.
// NO comparamos la contraseña aquí en el SQL — eso lo hace PHP
// después con password_verify(), porque el hash en la base de datos
// es irreversible y MySQL no puede compararlo directamente.
$sql = "SELECT * FROM cuentas WHERE usuario = '$usuario'";
$resultado = mysqli_query($conexion, $sql);

// mysqli_num_rows() cuenta cuántas filas devolvió la consulta.
// Si devuelve 1, el usuario existe. Si devuelve 0, no existe.
$num_filas = mysqli_num_rows($resultado);

// ====================================================================
// PASO 2: ¿Existe ese usuario en la base de datos?
// ====================================================================
if ($num_filas == 1) {

    // El usuario SÍ existe. Sacamos sus datos de la base de datos
    // (incluyendo el hash de la contraseña guardado).
    $fila = mysqli_fetch_assoc($resultado);

    // ================================================================
    // PASO 3: Verificar la contraseña con password_verify()
    // ================================================================
    // password_verify() es la función OPUESTA a password_hash().
    // Recibe DOS datos:
    // 1. La contraseña en texto plano que el usuario acaba de escribir
    //    en el formulario ($contrasena — ej: "admin123")
    // 2. El hash que está guardado en la base de datos
    //    ($fila['contrasena'] — ej: "$2y$10$J1e7Kl0WHuz...")
    //
    // Internamente, PHP aplica el MISMO proceso de hash a "admin123"
    // y compara el resultado con el hash guardado. Si coinciden,
    // devuelve true. Si no, devuelve false.
    // NUNCA "desencripta" el hash — simplemente compara los dos
    // resultados del mismo proceso, lo cual es mucho más seguro.
    if (password_verify($contrasena, $fila['contrasena'])) {

        // ============================================================
        // ¡CONTRASEÑA CORRECTA! Creamos la sesión
        // ============================================================
        // $_SESSION es un arreglo especial de PHP donde guardamos
        // información del usuario que ya autenticamos. Esta información
        // persiste entre páginas mientras dure la sesión (hasta que
        // el usuario cierre el navegador o cerremos la sesión
        // manualmente con session_destroy()).
        //
        // Guardamos el nombre de usuario en la sesión para poder
        // verificar en index.php si el usuario ya inició sesión.
        $_SESSION['usuario'] = $fila['usuario'];

        // También guardamos el id del usuario, útil para futuras
        // consultas personalizadas que podríamos necesitar.
        $_SESSION['id'] = $fila['id'];

        // Redirigimos al usuario hacia el formulario principal
        // (index.php), que es el contenido "protegido" del sistema.
        header("Location: index.php");

        // exit() obligatorio después de header() — detiene el resto
        // del código para evitar comportamientos inesperados.
        exit();

    } else {

        // ============================================================
        // Usuario existe PERO la contraseña es INCORRECTA
        // ============================================================
        // Regresamos al login con código de error 1.
        // IMPORTANTE: no le decimos al usuario si el error fue en el
        // usuario o en la contraseña — solo decimos "usuario o
        // contraseña incorrectos". Esto es una buena práctica de
        // seguridad: si dijéramos "el usuario existe pero la
        // contraseña es incorrecta", le estaríamos dando información
        // útil a alguien que quiera acceder sin permiso.
        header("Location: login.php?error=1");
        exit();
    }

} else {

    // ================================================================
    // El usuario NO existe en la base de datos
    // ================================================================
    // Mismo mensaje de error que cuando la contraseña es incorrecta,
    // por la misma razón de seguridad explicada arriba.
    header("Location: login.php?error=1");
    exit();
}

// Cerramos la conexión a la base de datos.
mysqli_close($conexion);

?>