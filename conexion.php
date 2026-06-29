<?php
// Este archivo se encarga de UNA sola cosa: conectar nuestro código PHP
// con la base de datos MySQL. Lo guardamos separado para poder
// reutilizarlo (con "include") en todos los demás archivos que
// necesiten hablar con la base de datos, sin repetir este código.

// Guardamos en una variable el nombre del servidor donde vive la base
// de datos. Como XAMPP corre en nuestro propio computador, siempre
// usamos "localhost" (que significa "esta misma máquina").
$servidor = "localhost";

// El usuario administrador de MySQL. "root" es el usuario que viene
// configurado por defecto en XAMPP, con permiso para hacer TODO
// dentro de la base de datos.
$usuario = "root";

// La contraseña de ese usuario "root". En nuestra instalación de
// XAMPP, este usuario NO tiene contraseña configurada, por eso
// dejamos las comillas vacías "". (Ojo: esto nunca se haría así en
// un proyecto real que va a internet, solo es válido para practicar
// en nuestro propio computador).
$contrasena = "";

// El nombre EXACTO de la base de datos que creamos en phpMyAdmin.
// Debe coincidir letra por letra con el nombre real.
$base_datos = "formulario_db";

// IMPORTANTE: en nuestro computador, el MySQL de XAMPP no usa el
// puerto normal (3306), porque ese puerto ya estaba ocupado por otro
// programa (MySQL80 de Windows). Por eso XAMPP movió su MySQL al
// puerto 3307, y tenemos que decírselo explícitamente a PHP aquí.
$puerto = 3307;

// Esta función (ya viene incluida en PHP, no la inventamos nosotros)
// es la que REALMENTE intenta conectarse a la base de datos, usando
// los 5 datos que definimos arriba: servidor, usuario, contraseña,
// nombre de la base de datos, y puerto.
// El resultado de ese intento (haya funcionado o no) se guarda en
// la variable $conexion, para poder usarla después en otros archivos.
$conexion = mysqli_connect($servidor, $usuario, $contrasena, $base_datos, $puerto);

// Aquí revisamos si la conexión SÍ funcionó o NO.
// El símbolo "!" significa "NO" / "negación".
// Esto se lee como: "SI la conexión NO se logró..."
if (!$conexion) {
    // die() detiene la ejecución de TODO el programa en este punto,
    // y muestra el mensaje que le indiquemos. No tiene sentido seguir
    // si no hay conexión a la base de datos.
    // El punto (.) sirve para "pegar" dos textos juntos (concatenar).
    // mysqli_connect_error() es otra función de PHP que nos dice
    // EXACTAMENTE por qué falló la conexión.
    die("Error de conexión: " . mysqli_connect_error());
}

// Aquí cerramos la "puerta" de PHP. Como este archivo es 100% PHP,
// no hay HTML después, así que cerramos directamente.
?>