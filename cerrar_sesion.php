<?php
// ====================================================================
// cerrar_sesion.php
// Este archivo destruye la sesión activa del usuario y lo regresa
// al login. Es como "quitarle la pulsera de acceso" al usuario
// para que no pueda volver a entrar sin identificarse de nuevo.
// ====================================================================

// session_start() es obligatorio al principio de cualquier archivo
// que trabaje con sesiones — incluso aquí donde vamos a DESTRUIR
// la sesión, primero debemos "abrirla" para poder acceder a ella.
session_start();

// session_destroy() elimina TODOS los datos de la sesión actual
// del servidor. Después de esta línea, $_SESSION queda vacío y
// cualquier página que revise isset($_SESSION['usuario']) va a
// encontrar que no existe — el usuario ya no está autenticado.
session_destroy();

// Redirigimos al usuario hacia el login, para que pueda volver
// a entrar si quiere, con sus credenciales.
header("Location: login.php");

// exit() obligatorio después de header() — detiene el resto del
// código inmediatamente para evitar comportamientos inesperados.
exit();

?>