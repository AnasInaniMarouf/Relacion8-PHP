<?php
function paginaError(string $mensaje)
{
    header("HTTP/1.0 404 $mensaje");
    inicioCabecera("PRACTICA 8");
    finCabecera();
    inicioCuerpo("ERROR", []);
    echo "<br />\n";
    echo $mensaje;
    echo "<br />\n";
    echo "<br />\n";
    echo "<br />\n";
    echo "<a href='/index.php'>Ir a la pagina principal</a>\n";
    finCuerpo();
}
function inicioCabecera(string $titulo, string $colorFondo = "#A5D6A7", string $colorTexto = "#1B5E20")
{
?>
    <!DOCTYPE html>
    <html lang="es">

    <head>
        <meta charset="utf-8">
        <!-- Always force latest IE rendering engine (even in intranet) &
Chrome Frame
Remove this if you use the .htaccess -->
        <meta http-equiv="X-UA-Compatible"
            content="IE=edge,chrome=1">
        <title><?php echo $titulo ?></title>
        <meta name="description" content="">
        <meta name="author" content="Administrador">
        <meta name="viewport" content="width=device-width; initialscale=1.0">
        <!-- Replace favicon.ico & apple-touch-icon.png in the root of
your domain and delete these references -->
        <link rel="shortcut icon" href="/favicon.ico">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        <link rel="stylesheet" type="text/css" href="/estilos/base.css">
        <!--Se le aplican estilos aparte para el color del fondo y del texto-->
        <style>
            * {
                color: <?php echo $colorTexto ?>;
            }

            #documento {
                background-color: <?php echo $colorFondo ?>;
            }
        </style>
    <?php
}
function finCabecera()
{
    ?>
    </head>
<?php
}
function inicioCuerpo(string $cabecera, array $ubicacion = [])
{
    global $acceso;

?>
    <body>
        <div id="documento">

            <header>
                <h1 id="titulo">
                    <a href="../../index.php"><img src="../../imagenes/wb.png"></img></a>
                    <?php echo $cabecera; ?>
                </h1>
            </header>
            <!--Para que muestre el usuario en todas las paginas-->
            <div id="barraLogin">
                <?php if (isset($acceso) && $acceso->hayUsuario()){ ?>
                    <label>Usuario: <strong><?php echo $acceso->getNombre(); ?></strong></label>
                    <button class="boton"><a href="/aplicacion/acceso/logout.php">Cerrar sesión</a></button>
                <?php } ?>
            </div>
            <div id="barraMenu">
                <ul>
                    <li><a href="/aplicacion/principal/pruebas.php">Pruebas</a></li>
                    <li><a href="/aplicacion/relacion8/index.php">Relacion 8</a></li>
                </ul>
            </div>
            <div id="barraUbicacion">
                <?php

                echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";

                if ($ubicacion) {

                    foreach ($ubicacion as $elemento) {
                        if (isset($elemento["ENLACE"])) {
                            echo "<a href='{$elemento["ENLACE"]}' >";
                        }
                        
                        echo $elemento["TEXTO"];

                        if($elemento != end($ubicacion)) {
                            echo " > ";
                        }

                        if (isset($elemento["ENLACE"])) {
                            echo "</a>";
                        }

                        // if (isset($elemento["ADICIONAL"]))
                        //     echo $elemento["ADICIONAL"];
                        // else
                        //     echo "&nbsp;&nbsp;";

                        //otra solucion
                        /*                                if (isset($elemento["ENLACE"]))
                                    {
                                        echo "<a href='{$elemento["ENLACE"]}' >";
                                        echo $elemento["TEXTO"];
                                        if (isset($elemento["ADICIONAL"]))
                                            echo $elemento["ADICIONAL"];
                                            else
                                            echo "&nbsp;&nbsp;";
                                        echo "</a>";
                                    }
                                    else
                                    {
                                        echo $elemento["TEXTO"];
                                        if (isset($elemento["ADICIONAL"]))
                                            echo $elemento["ADICIONAL"];
                                            else
                                            echo "&nbsp;&nbsp;";
                                
                                    }
*/
                    }
                }

                echo "<br><br>";
                ?>
            </div>

            <div>
<?php
}

function finCuerpo()
{
?>
                <br />
            </div>
            <footer>
                <hr width="90%"  />  
                <div>
                    &copy; Copyright  by Anas
                </div>
            </footer>
        </div>
    </body>
</html>
<?php
}