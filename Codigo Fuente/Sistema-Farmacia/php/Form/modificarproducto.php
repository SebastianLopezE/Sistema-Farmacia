<?php 

include_once('../global.php'); //conexion

if(isset($_POST['guardar']))
{
    $Id = $_GET['id'];
	$Descripcion = $_POST['descripcion'];
    $Cantidad = $_POST['cantidad'];
    $Precio = $_POST['precio'];

    $query = "UPDATE producto SET descripcion = '$Descripcion',cantidad = $Cantidad,precio = $Precio where id = $Id";

    $query_run = mysqli_query($conexion,$query);

    if ($query_run)
    {
        header('Location: inventario.php?rol='. $_GET['rol']);
    }
    else
    {
        echo '<script type="text/javascript"> alert("Error al Modificar") </script>';
    }
}
 ?>