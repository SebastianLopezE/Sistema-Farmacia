<?php 

include_once('../global.php'); //conexion

if(isset($_POST['guardar']))
{
	$Numempleado = $_POST['numempleado'];
    $Nombre = $_POST['nombre'];
    $Apellidomat = $_POST['apellidopat'];
    $Apellidomat = $_POST['apellidomat'];
    $Correo = $_POST['correo'];
    $Telefono = $_POST['telefono'];

    $query = "UPDATE empleados SET nombre = '$Nombre',apellidopat = '$Apellidomat',apellidomat = '$Apellidomat', correo = '$Correo', telefono = '$Telefono' where numempleado= '$Numempleado'";

    $query_run = mysqli_query($conexion,$query);

    if ($query_run)
    {
        header('Location: empleados.php');
    }
    else
    {
        echo '<script type="text/javascript"> alert("Error al Modificar") </script>';
    }
}
 ?>