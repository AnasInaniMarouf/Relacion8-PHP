<?php
date_default_timezone_set('Europe/Berlin');
define("RUTABASE", dirname(__FILE__));
//define("MODO_TRABAJO","produccion"); //en "produccion o en desarrollo
define("MODO_TRABAJO", "desarrollo"); //en "produccion o en desarrollo
if (MODO_TRABAJO == "produccion")
    error_reporting(0);
else
    error_reporting(E_ALL);
spl_autoload_register(function ($clase) {
    $ruta = RUTABASE . "/scripts/clases/";
    $fichero = $ruta . "$clase.php";
    if (file_exists($fichero)) {
        require_once($fichero);
    } else {
        throw new Exception("La clase $clase no se ha encontrado.");
    }
});
require_once(RUTABASE . "/aplicacion/clases/RegistroTexto.php");
include(RUTABASE . "/aplicacion/plantilla/plantilla.php");
//include(RUTABASE . "/aplicacion/config/acceso_bd.php");

//creo todos los objetos que necesita mi aplicación
define("COLORESTEXTO", ["verde"=>"green",   //constante para los colores del texto
                        "negro"=>"black",
                        "azul"=>"blue",
                        "morado"=>"purple"]);

//constante para los colores de fondo
define("COLORESFONDO", ["verde"=>"#A5D6A7",
                        "azul claro"=>"lightblue",
                        "cyan claro"=>"lightcyan",
                        "verde azulado"=>"teal",
                        "verde claro"=>"lightgreen"]); 

session_name("sesion"); //nombre de la sesion
session_start();    //se inicia la sesion para recoger los datos

$aclArray = new ACLArray();
$acceso = new Acceso();