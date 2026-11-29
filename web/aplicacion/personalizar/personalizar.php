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
        "TEXTO" => "Personalizar",
        "ENLACE" => ""
    ]
];

//si no hay ningun usuario logeado
if(!$acceso->hayUsuario()) {
    header("location: /aplicacion/relacion8/index.php");    //se le lleva al index para el login
    exit;
}

//si el usuario esta validado pero no tiene el permiso 1 se muestra la pagina de error
if(!$acceso->puedePermiso(1)) {
    paginaError("No tiene permiso para acceder a esta pagina");
    exit;
}

//si no estan creadas las cookies de los colores se crean asignandolas colores
if(!isset($_COOKIE["colorFondo"])) {
    setcookie("colorFondo", "#A5D6A7", time() + 3600);
    $_COOKIE["colorFondo"] = "#A5D6A7"; //se lo tengo que asignar tambien asi para que no de error la primera vez
}

if(!isset($_COOKIE["colorTexto"])) {
    setcookie("colorTexto", "#1B5E20", time() + 3600);
    $_COOKIE["colorTexto"] = "#1B5E20";
}

//si se ha pulsado el boton para cambiar el color
if(isset($_POST["cambiarColor"])) {
    //se cambian el valor de las cookies al valor del combo seleccionado
    setcookie("colorFondo", $_POST["colorFondo"], time() + 3600);
    setcookie("colorTexto", $_POST["colorTexto"], time() + 3600);

    //se lo asigno aqui para que funcione inmediatamente y no haya que recargar la pagina otra vezl
    $_COOKIE["colorFondo"] = $_POST["colorFondo"];
    $_COOKIE["colorTexto"] = $_POST["colorTexto"];
}

//al final de todas las condiciones le asigno a las variables los valores de las cookies
$colorFondo = $_COOKIE["colorFondo"];
$colorTexto = $_COOKIE["colorTexto"];

// Dibuja la plantilla de la vista
inicioCabecera("Personalizar", $colorFondo, $colorTexto);   //se lo paso a la cabecera para que se le puedan aplicar los estilos
cabecera();
finCabecera();

inicioCuerpo("Personalizar", $barra);
cuerpo(); // Llamo a la vista
finCuerpo();

// **********************************************************
function cabecera(){}

// Vista
function cuerpo(){
?>
<main class="contenidoPrincipal">
<?php
    formulario();
?>
</main>
<?php
}

function formulario() {
?>
    <form action="personalizar.php" method="post">
        <label>Color de Fondo:</label>
        <select name="colorFondo">
        <?php foreach(COLORESFONDO as $clave => $valor) :?>
            <option value="<?php echo $valor ?>"><?php echo $clave ?></option>
        <?php endforeach; ?>
        </select>
        <br>
        <label>Color del Texto:</label>
        <select name="colorTexto">
        <?php foreach(COLORESTEXTO as $clave => $valor) :?>
            <option value="<?php echo $valor ?>"><?php echo $clave ?></option>
        <?php endforeach; ?>
        </select>
        <br>
        <button type="submit" name="cambiarColor" class="boton">Cambiar colores</button>
    </form>
<?php
}