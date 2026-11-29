<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");

// Controlador
$barra = [
    [
        "TEXTO" => "Inicio",
        "ENLACE" => "/index.php"
    ],
    [
        "TEXTO" => "Relacion 8",
        "ENLACE" => "/aplicacion/relacion8/index.php"
    ],
    [
        "TEXTO" => "Pagina Color",
        "ENLACE" => ""
    ]
];

//si no hay ningun usuario logeado
if(!$acceso->hayUsuario()) {
    header("location: /aplicacion/relacion8/index.php");    //se le lleva al index para el login
    exit;
}

//si estan creadas las cookies de los colores se le asignan a las variables para mas tarde cambiarlas en la plantilla
if(isset($_COOKIE["colorFondo"])) $colorFondo = $_COOKIE["colorFondo"];
    else $colorFondo = "#A5D6A7";   //si no se le asignan los valores por defecto

if(isset($_COOKIE["colorTexto"])) $colorTexto = $_COOKIE["colorTexto"];
    else $colorTexto = "#1B5E20";

//si esta creada la cookie del contador se aumenta el valor en 1
if (isset($_COOKIE["contadorAccesoPagina"])) {
    setcookie("contadorAccesoPagina", ($_COOKIE["contadorAccesoPagina"]+1), time() + 3600);
} else {    //si no esta creada se crea
    setcookie("contadorAccesoPagina", 2, time() + 3600);    //time() + 3600 para que expire en una hora la cookie
}

$cont = $_COOKIE["contadorAccesoPagina"] ?? 1;

// Dibuja la plantilla de la vista
inicioCabecera("Color", $colorFondo, $colorTexto);
cabecera();
finCabecera();

inicioCuerpo("Color", $barra);
cuerpo($cont); // Llamo a la vista
finCuerpo();

// **********************************************************
function cabecera(){}

// Vista
function cuerpo(int $cont){
?>
<main class="contenidoPrincipal">
<?php
    echo "Numero de veces que se ha accedido a la pagina: " . $cont;
?>
</main>
<?php
}