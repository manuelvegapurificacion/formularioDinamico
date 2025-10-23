<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $mysqli = new mysqli($servidor, $usuario, $contraseña, $basedatos);
        $mysqli->connect_errno;
        $mysqli->connect_error;

        if(isset($_POST["info"])){
            $email=$_POST["email"];

            if($_POST["nombre"]=""){
                $nombre="NULL";
            }else{
                $nombre=$_POST["nombre"];
            }

            $consulta="SELECT idDesierto FROM desiertos WHERE valor LIKE %".$_POST["desierto"]."%";
            $resultado=$mysqli->query($consulta);
            $filaDesierto=$resultado->fetch_assoc();
            $idDesierto = (int)$filaDesierto['idDesierto'];

            $consulta="INSERT INTO usuarios (nombre, email, idDesierto) VALUES ('$nombre', '$email', $idDesierto)";

            $consulta="SELECT idUsuario FROM usuarios WHERE email LIKE '%".$email."%'";
            $resultado=$mysqli->query($consulta);
            $filaUsuario=$resultado->fetch_assoc();
            $idUsuario = (int)$filaUsuario['idUsuario'];

            foreach ($_POST['ayuda'] as $ayuda){
                
            }
        }
    ?>    
</body>
</html>