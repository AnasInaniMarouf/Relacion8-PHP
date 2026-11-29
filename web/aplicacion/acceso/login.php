<?php
/**
 * Fichero que verificará si existe el usuario y 
 * la contraseña es correcta (clase ACL) y registra
 * en la sesión el usuario validado (clase Acceso)
 */

include_once(dirname(__FILE__) . "/../../cabecera.php");

//si se accede directamente sin enviar el formulario se vuelve al index
if(!isset($_POST["nick"]) || !isset($_POST["contraseña"])) {
    header("location: /aplicacion/relacion8/index.php");
    exit;
}

$nick = $_POST["nick"];
$contraseña = $_POST["contraseña"];

if($aclArray->esValido($nick, $contraseña)) {
    $codUsuario = $aclArray->getCodUsuario($nick);
    $acceso->registrarUsuario($nick, $aclArray->getNombre($codUsuario), $aclArray->getPermisos($codUsuario));
    header("location: /aplicacion/relacion8/index.php");    //muestra otra vez la pagina
} else {
    paginaError("El Nick o la contraseña no son correctos");
}