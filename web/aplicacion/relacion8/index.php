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
        "ENLACE" => ""
    ]
];

// Dibuja la plantilla de la vista
inicioCabecera("Sesiones y Seguridad");
cabecera();
finCabecera();

inicioCuerpo("Relacion 8: Sesiones y Seguridad", $barra);
cuerpo($acceso); // Llamo a la vista
finCuerpo();

// **********************************************************
function cabecera(){}

// Vista
function cuerpo(Acceso $acceso){
?>
<ul class="menuOpciones">
<?php if ($acceso->hayUsuario()){ ?>
    <li><a href="/aplicacion/texto/verTextos.php">Textos</a></li>
    <li><a href="/aplicacion/personalizar/index.php">Pagina Color</a></li>
    <?php if ($acceso->puedePermiso(1)){ ?>
    <li><a href="/aplicacion/personalizar/personalizar.php">Personalizar</a></li>
    <?php } ?>
<?php } ?>
</ul>
<main class="contenidoPrincipal">
<?php login($acceso); ?>
</main>
<?php
}

function login(Acceso $acceso) {
    if($acceso->hayUsuario()) {
    ?>
        <form action="/aplicacion/acceso/logout.php" method="post">
            <label>Iniciado sesion como: <strong><?php echo $acceso->getNombre(); ?></strong></label>
            <br>
            <button type="submit">Logout</button>
        </form>
    <?php
    } else {
    ?>
        <form action="/aplicacion/acceso/login.php" method="post">
            <label>Nick: </label>
            <input type="text" name="nick">
            <br>
            <label>Contraseña: </label>
            <input type="password" name="contraseña">
            <br>
            <button type="submit">Login</button>
        </form>
    <?php
    }
}