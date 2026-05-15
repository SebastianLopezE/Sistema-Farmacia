<?php
session_start();
if(isset($_GET["page"])){
	$page=$_GET["page"];
}else{
	$page=0;
}

require_once '../Config/conexion.php';
require_once '../Model/Producto.php';
include_once '../php/Clases/conexion.php';

switch($page){

	case 1:
		$objProducto = new Producto();
		$json = array();
		$json['msj'] = 'Producto Agregado';
		$json['success'] = true;
	
		if (isset($_POST['producto_id']) && isset($_POST['cantidad'])) {
			try {
				$cantidad = $_POST['cantidad']; //input carrito.php
				$producto_id = $_POST['producto_id'];
				
				$Sql = $con->prepare("SELECT cantidad FROM producto WHERE id = $producto_id");
				$Sql->execute();
				$resultadoBD = $Sql->fetchAll();

				foreach($resultadoBD as $reg)
				{
					$cantidadBD = $reg['cantidad'];
				}
				if($cantidad <= $cantidadBD)
				{
					$resultado_producto = $objProducto->getById($producto_id);
					$producto = $resultado_producto->fetchObject();
					$descripcion = $producto->descripcion;
					$precio = $producto->precio;
					
					$subtotal = $cantidad * $precio;
					
					$_SESSION['detalle'][$producto_id] = array('id'=>$producto_id, 'producto'=>$descripcion, 'cantidad'=>$cantidad, 'precio'=>$precio, 'subtotal'=>$subtotal);

					$json['success'] = true;

					echo json_encode($json);
				}else{
					$json['msj'] = 'La cantidad no coincide con la inventariada';
					$json['success'] = false;
					echo json_encode($json);
				}
			} catch (PDOException $e) {
				$json['msj'] = $e->getMessage();
				$json['success'] = false;
				echo json_encode($json);
			}
		}else{
			$json['msj'] = 'Ingrese un producto y/o ingrese cantidad';
			$json['success'] = false;
			echo json_encode($json);
		}
		break;

	case 2:
		$json = array();
		$json['msj'] = 'Producto Eliminado';
		$json['success'] = true;
	
		if (isset($_POST['id'])) {
			try {
				unset($_SESSION['detalle'][$_POST['id']]);
				$json['success'] = true;
	
				echo json_encode($json);
	
			} catch (PDOException $e) {
				$json['msj'] = $e->getMessage();
				$json['success'] = false;
				echo json_encode($json);
			}
		}
		break;
		
	case 3:
		$objProducto = new Producto();
		$json = array();
		$json['msj'] = 'Pago con Exito';
		$json['success'] = true;
		$json['foliot_detalle'] = '';
	
		if (count($_SESSION['detalle'])>0) {
			try {
				$objProducto->guardarVenta();
				$registro_ultima_venta = $objProducto->getUltimaVenta();
				$result_ultima_venta = $registro_ultima_venta->fetchObject();
				$foliot_detalle = $result_ultima_venta->ultimo;
				foreach($_SESSION['detalle'] as $detalle):
					$idproducto = $detalle['id'];
					$cantidad = $detalle['cantidad'];
					$precio = $detalle['precio'];
					$subtotal = $detalle['subtotal'];
					$objProducto->guardarDetalleVenta($foliot_detalle, $idproducto, $cantidad, $precio, $subtotal);
				endforeach;
				
				$_SESSION['detalle'] = array();
						
				$json['success'] = true;
				$json['foliot_detalle'] = $foliot_detalle;
	
				echo json_encode($json);
	
			} catch (PDOException $e) {
				$json['msj'] = $e->getMessage();
				$json['success'] = false;
				echo json_encode($json);
			}
		}else{
			$json['msj'] = 'No hay productos agregados';
			$json['success'] = false;
			echo json_encode($json);
		}
		break;

}
?>