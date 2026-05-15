<?php
include_once '../Clases/conexion.php';
$opcion = $_GET['opcion'];

switch($opcion){

	case 1:
        $sentencia_select = $con->prepare('SELECT * FROM producto WHERE cantidad >= 0 AND cantidad <= 5');
        $sentencia_select->execute();
        $resultado = $sentencia_select->fetchAll();
        $json = json_encode($resultado);
        echo $json;
		break;
}
?>