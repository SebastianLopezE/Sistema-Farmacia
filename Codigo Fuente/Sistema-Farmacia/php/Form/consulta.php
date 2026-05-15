<?php 

    include_once '../Clases/conexion.php';
    $iOpcion = $_GET['opcion'];
    if($iOpcion == 1)
    {
        if(isset($_GET['numempleado'])){
            $numempleado=(int) $_GET['numempleado'];
            $delete=$con->prepare('DELETE FROM empleados WHERE numempleado= :numempleado');
            $delete->execute(array(
                ':numempleado'=>$numempleado
            ));
            header('Location: empleados.php');
        }else{
            header('Location: empleados.php');
        }
    }
    elseif($iOpcion == 2)
    {
        if(isset($_GET['id'])){
            $Id=(int) $_GET['id'];
            $rol = $_GET['rol'];
            $delete=$con->prepare('DELETE FROM producto WHERE id= :id');
            $delete->execute(array(':id'=>$Id));
            header('Location: inventario.php?rol='. $rol);
        }else{
            header('Location: inventario.php?rol='. $rol);
        }
    }
 ?>