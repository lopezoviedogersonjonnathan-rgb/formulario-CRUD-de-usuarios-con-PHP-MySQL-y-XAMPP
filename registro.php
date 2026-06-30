<?php
// ====================================================================
// registro.php
// Este archivo muestra el formulario visual donde una persona puede
// CREAR una cuenta nueva en el sistema (usuario + contraseña).
// Su único trabajo es MOSTRAR el formulario — no procesa ni guarda
// nada por sí mismo. Cuando el usuario llena los datos y da clic en
// "Registrarse", los datos viajan hacia guardar_cuenta.php.
// ====================================================================
?>

<!DOCTYPE html>
<!-- Le decimos al navegador que este documento está escrito en
     HTML5, la versión moderna del lenguaje. -->
<html lang="es">
<!-- lang="es" le indica al navegador que el idioma es español,
     útil para lectores de pantalla y motores de búsqueda. -->

<head>
    <!-- UTF-8 es el "diccionario" de caracteres más completo,
         necesario para que tildes, ñ, etc., se vean bien. -->
    <meta charset="UTF-8">

    <!-- Texto que aparece en la pestañita del navegador. -->
    <title>Registro de cuenta</title>

    <!-- Conectamos el mismo style.css que ya tenemos, para que
         el formulario de registro se vea igual de bonito que
         el resto del proyecto. -->
    <link rel="stylesheet" href="./style.css">
</head>

<body>

    <!-- div con class="contenedor" usa los estilos que ya
         definimos en style.css: caja blanca, centrada, con
         sombra y esquinas redondeadas. -->
    <div class="contenedor">

        <!-- Título visible de esta sección. -->
        <h2>Crear cuenta nueva</h2>

        <!-- action="guardar_cuenta.php" -> cuando se envíe el
             formulario, los datos van hacia guardar_cuenta.php.
             method="POST" -> los datos viajan ocultos (no se
             ven en la URL), ideal para usuario y contraseña. -->
        <form action="guardar_cuenta.php" method="POST">

            <!-- Label conectado con el input de usuario a
                 través de for="usuario" / id="usuario". -->
            <label for="usuario">Usuario:</label>

            <!-- type="text"    -> acepta cualquier texto.
                 id="usuario"   -> conecta con el label.
                 name="usuario" -> etiqueta que PHP usará para
                                   identificar este dato con
                                   $_POST['usuario'].
                 placeholder    -> texto de ayuda que se ve
                                   cuando la casilla está vacía.
                 required       -> campo obligatorio, el
                                   navegador no deja enviar el
                                   formulario si está vacío. -->
            <input type="text"
                   id="usuario"
                   name="usuario"
                   placeholder="Ingrese un nombre de usuario"
                   required>

            <label for="contrasena">Contraseña:</label>

            <!-- type="password" -> igual que type="text" pero
                 oculta los caracteres con puntitos (●●●●),
                 para que nadie vea lo que escribes mirando
                 la pantalla. -->
            <input type="password"
                   id="contrasena"
                   name="contrasena"
                   placeholder="Ingrese una contraseña"
                   required>

            <label for="confirmar">Confirmar contraseña:</label>

            <!-- Este segundo campo de contraseña es una buena
                 práctica: le pedimos al usuario que escriba
                 su contraseña DOS veces, para asegurarnos de
                 que no la escribió mal por error. En
                 guardar_cuenta.php verificaremos que ambas
                 coincidan antes de guardar. -->
            <input type="password"
                   id="confirmar"
                   name="confirmar"
                   placeholder="Repita la contraseña"
                   required>

            <!-- Botón de envío: junta todos los datos del
                 formulario y los manda hacia guardar_cuenta.php
                 usando method="POST". -->
            <button type="submit">Registrarse</button>

        </form>

        <!-- Link para que el usuario que YA tiene cuenta pueda
             ir directamente al login, sin tener que escribir
             la URL manualmente. -->
        <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a></p>

    </div>

</body>
</html>