<?php
session_start();
    include_once 'Clases/conexion.php';

    $correo = $_POST['email'];
    $contrasena = $_POST['password'];
    if ($con)
    {
        if($correo != '' && $contrasena != '')
        {
            $sqlQuery=$con->prepare("SELECT * FROM usuarios WHERE correo = '$correo' AND contrasena = '$contrasena'");
	        $sqlQuery->execute();
            $resultado = $sqlQuery->fetchAll();
            //$filas = mysqli_num_rows($resultado);

            if(count($resultado) > 0){
                foreach($resultado as $fila){
                    $nombre = $fila['nombre'];
                    $rol = $fila['rol'];
                    $_SESSION['nombre'] = $nombre;
                    $_SESSION['rol'] = $rol;
                }
                if($correo == 'admin'){
                    header("Location: menu.php?nombre=$nombre&rol=$rol");
                    exit;
                }
                else{
                    header("location: menu-vendedor.php?nombre=$nombre&rol=$rol");
                    exit;
                }   
            }
            else{
                echo "<script>alert('Error en la autenticación'); window.location.href = '../index.php';</script>";
            }

            mysqli_free_result($resultado);
            mysqli_close($con);
        } else{
            var_dump('Datos Vacios');
        }
    } else{
        var_dump('Sin conexion');
    }
?>