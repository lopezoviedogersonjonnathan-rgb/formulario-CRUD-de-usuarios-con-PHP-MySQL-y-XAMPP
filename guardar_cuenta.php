<?php
// ====================================================================
// guardar_cuenta.php
// Este archivo recibe los datos del formulario de registro.php y
// se encarga de:
// 1. Verificar que las dos contraseñas escritas sean idénticas
// 2. Encriptar (hashear) la contraseña con password_hash()
// 3. Guardar el usuario y la contraseña encriptada en la base
//    de datos (tabla "cuentas")
// ====================================================================

// Traemos la conexión a la base de datos ya lista.
include "conexion.php";

// Recibimos los 3 datos que llegaron desde el formulario de
// registro.php, usando $_POST porque el formulario tenía
// method="POST". Cada dato está identificado por el mismo
// nombre que tenía en el atributo name="..." del input.
$usuario    = $_POST['usuario'];
$contrasena = $_POST['contrasena'];
$confirmar  = $_POST['confirmar'];

// ====================================================================
// VERIFICACIÓN 1: ¿Las dos contraseñas son idénticas?
// ====================================================================
// El operador "!=" significa "NO es igual a". Entonces esto se lee:
// "SI la contraseña NO es igual a la confirmación..."
if ($contrasena != $confirmar) {

    // Si no coinciden, NO guardamos nada y regresamos al formulario
    // de registro con un mensaje de error en la URL.
    // header("Location: ...") redirige al navegador hacia otra página.
    // El "?error=1" que agregamos al final es un dato extra que viaja
    // por la URL (GET), que podríamos usar para mostrar un mensaje
    // de error en registro.php (por ahora lo dejamos así de simple).
    header("Location: registro.php?error=1");

    // exit() detiene la ejecución del resto del código inmediatamente.
    // Es importante ponerlo SIEMPRE después de un header("Location:"),
    // porque sin él PHP seguiría ejecutando las líneas de abajo aunque
    // ya haya redirigido al usuario, lo que puede causar errores raros.
    exit();
}

// ====================================================================
// VERIFICACIÓN 2: ¿El usuario ya existe en la base de datos?
// ====================================================================
// Antes de guardar, revisamos si ya existe una cuenta con ese mismo
// nombre de usuario, para evitar duplicados.
//
// SELECT COUNT(*) -> "cuenta cuántas filas coinciden"
// FROM cuentas    -> "en la tabla cuentas"
// WHERE usuario = '$usuario' -> "donde el usuario sea igual al
//                               que recibimos del formulario"
$sql_verificar = "SELECT COUNT(*) as total FROM cuentas WHERE usuario = '$usuario'";
$resultado_verificar = mysqli_query($conexion, $sql_verificar);
$fila_verificar = mysqli_fetch_assoc($resultado_verificar);

// Si el total de coincidencias es mayor a 0, ese usuario ya existe.
if ($fila_verificar['total'] > 0) {

    // Regresamos al registro con un código de error diferente (2)
    // para poder distinguir este caso del anterior si quisiéramos.
    header("Location: registro.php?error=2");
    exit();
}

// ====================================================================
// ENCRIPTACIÓN DE LA CONTRASEÑA con password_hash()
// ====================================================================
// Esta es la función más importante de todo este archivo.
// password_hash() toma la contraseña en texto plano ("123456") y
// la convierte en un hash irreversible, algo como:
// "$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17ldy"
//
// PASSWORD_DEFAULT es una constante (un valor fijo ya definido en
// PHP) que le dice a la función qué algoritmo usar para el hash.
// Actualmente usa "bcrypt", que es uno de los más seguros. Lo
// mejor de usar PASSWORD_DEFAULT (en vez de especificar el
// algoritmo directamente) es que si PHP en el futuro cambia a un
// algoritmo más seguro, tu código lo adoptará automáticamente
// sin que tengas que cambiar nada.
$contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT);

// ====================================================================
// GUARDAR en la base de datos
// ====================================================================
// Ahora sí guardamos el usuario y la contraseña YA ENCRIPTADA.
// Fíjate que NUNCA guardamos $contrasena (el texto plano original)
// — siempre guardamos $contrasena_hash (el hash irreversible).
// Así, aunque alguien acceda a la base de datos, solo verá el hash,
// nunca la contraseña real.
$sql = "INSERT INTO cuentas (usuario, contrasena)
        VALUES ('$usuario', '$contrasena_hash')";

if (mysqli_query($conexion, $sql)) {

    // Si el registro fue exitoso, redirigimos al login para que
    // el usuario pueda iniciar sesión con su cuenta recién creada.
    header("Location: login.php?registro=exitoso");
    exit();

} else {

    // Si algo falló al guardar (error de base de datos), regresamos
    // al registro con un código de error diferente.
    header("Location: registro.php?error=3");
    exit();

}

// Cerramos la conexión a la base de datos.
mysqli_close($conexion);

?>