<?php
    require('configdb.php');
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="estilo.css">
        <title>Desertificación</title>
    </head>
    <body>
        <section id="encuesta">
            <h2>Encuesta para lectores</h2>
            <form action="resultado.php" method="GET">
                <?php
                    $mysqli = new mysqli($servidor, $usuario, $contraseña, $basedatos);
                    $mysqli->connect_errno;
                    $mysqli->connect_error;

                    $consulta="
                        CREATE TABLE IF NOT EXISTS ayudas( idAyuda tinyint primary key AUTO_INCREMENT, valor varchar(20), descripcion varchar(50) );
                        CREATE TABLE IF NOT EXISTS desiertos( idDesierto tinyint primary key AUTO_INCREMENT, valor varchar(8), nombre varchar(10) );
                        CREATE TABLE IF NOT EXISTS usuarios(idUsuario tinyint primary key AUTO_INCREMENT, nombre varchar(50) null, email varchar (100) unique not null, idDesierto tinyint, FOREIGN KEY (idDesierto) REFERENCES desiertos(idDesierto) );
                        CREATE TABLE IF NOT EXISTS respuestasAyudas(idUsuario tinyint, idAyuda tinyint, FOREIGN KEY (idUsuario) REFERENCES usuarios(idUsuario), FOREIGN KEY (idAyuda) REFERENCES ayudas(idAyuda), CONSTRAINT PK_respuestasAyudas PRIMARY KEY (idUsuario, idAyuda) );
                    ";
                    $mysqli->multi_query($consulta);
                    do {
                        if ($res = $mysqli->store_result()) {
                            $res->free();
                        }
                    } while ($mysqli->more_results() && $mysqli->next_result());

                    $consulta="SELECT * FROM desiertos";
                    $resultado=$mysqli->query($consulta);
                    if($resultado->num_rows==0){
                        $consulta="
                            INSERT INTO desiertos(valor, nombre) VALUES ('sahara', 'Sáhara');
                            INSERT INTO desiertos(valor, nombre) VALUES ('gobi', 'Gobi');
                            INSERT INTO desiertos(valor, nombre) VALUES ('chaco', 'Gran Chaco');
                            INSERT INTO desiertos(valor, nombre) VALUES ('kalahari', 'Kalahari');
                        ";
                        $mysqli->multi_query($consulta);
                        do {
                            if ($res = $mysqli->store_result()) {
                                $res->free();
                            }
                        } while ($mysqli->more_results() && $mysqli->next_result());
                    }
                    if($resultado=$mysqli->store_result()){
                        $resultado->free();
                    }

                    $consulta="SELECT * FROM ayudas";
                    $resultado=$mysqli->query($consulta);
                    if($resultado->num_rows==0){
                        $consulta="
                            INSERT INTO ayudas(valor, descripcion) VALUES ('reforestacion', 'Reforestación');
                            INSERT INTO ayudas(valor, descripcion) VALUES ('agua', 'Conservación del agua');
                            INSERT INTO ayudas(valor, descripcion) VALUES ('educacion', 'Educación ambiental');
                            INSERT INTO ayudas(valor, descripcion) VALUES ('agricultura', 'Agricultura sostenible');
                        ";
                        $mysqli->multi_query($consulta);
                        do {
                            if ($res = $mysqli->store_result()) {
                                $res->free();
                            }
                        } while ($mysqli->more_results() && $mysqli->next_result());
                    }

                    echo("<p>");
                        echo("¿En qué área crees que podrías ayudar a parar la desertificación?</br>");
                        $consulta="SELECT * FROM ayudas";
                        $resultado=$mysqli->query($consulta);
                        while($fila = $resultado->fetch_assoc()){
                            echo("<input type='checkbox' name='ayuda[]' value=".$fila['valor']."/>".$fila['descripcion']."</br>");
                        }
                    echo("</p>");

                    echo("<p>");
                        echo("¿Qué desierto le preocupa más?</br>");
                        $consulta="SELECT * FROM desiertos";
                        $resultado=$mysqli->query($consulta);
                        echo("<select name='desierto'>");
                            while($fila = $resultado->fetch_assoc()) {
                                echo("<option value=".$fila['valor'].">".$fila['nombre']."</option>");
                            }
                        echo("</select>");
                    echo("</p>");

                    echo("<p>");
                        echo("¿Estarías dispuesto a recibir mas información y noticias sobre la desertificación?</br>");
                        echo("<input type='checkbox' name='info'/>Sí, acepto suscribirme al boletín de correos</br>");
                        echo("<input type='text' name='nombre' placeholder='Nombre'/></br>");
                        echo("<input type='email' name='email' placeholder='Correo electrónico' required/></br>");
                    echo("</p>");

                    echo("<p>");
                            echo("<input type='reset' value='Borrar'/>");
                            echo("<input type='submit' value='Enviar'/>");
                    echo("</p>");

                    echo("<hr>");
                    echo("<h1>Filas de la tabla que alimenta el SELECT OPTION</h1>");
                    echo("<table>");
                            echo("<tr>");
                                echo("<th>Id</th>");
                                echo("<th>Valor</th>");
                                echo("<th>Nombre del desierto</th>");
                            echo("</tr>");
                            $consulta="SELECT * FROM desiertos";
                            $resultado=$mysqli->query($consulta);
                            while($fila=$resultado->fetch_assoc()){
                                echo("<tr>");
                                    echo("<td>".$fila['idDesierto']."</td>");
                                    echo("<td>".$fila['valor']."</td>");
                                    echo("<td>".$fila['nombre']."</td>");
                                echo("</tr>");
                            }
                    echo("</table>");
                    $mysqli->close();
                ?>
            </form>
        </section>
    </body>
</html>