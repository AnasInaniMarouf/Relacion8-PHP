<?php
/**
 * Fichero que quitará el registro del
 * usuario (clase Acceso) y que redireccionará a index.php
 */

include_once(dirname(__FILE__) . "/../../cabecera.php");

$acceso->quitarRegistroUsuario();   //se le quita el registro al usuario 
header("location: /aplicacion/relacion8/index.php");
