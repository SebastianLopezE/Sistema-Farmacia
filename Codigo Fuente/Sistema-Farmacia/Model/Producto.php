<?php
class Producto
{
	function get(){
		$sql = "SELECT * FROM producto WHERE cantidad != 0";
		global $cnx;
		return $cnx->query($sql);
	}
	
	function getById($id){
		$sql = "SELECT * FROM producto WHERE id=$id";
		global $cnx;
		return $cnx->query($sql);
	}
	
	function guardarVenta(){
		$sql = "INSERT INTO ticketfolio (fecha) values (NOW())";
		global $cnx;
		return $cnx->query($sql);
	}
	
	function getUltimaVenta()
	{
		$sql = "SELECT LAST_INSERT_ID() as ultimo";
		global $cnx;
		return $cnx->query($sql);
	}
	
	function guardarDetalleVenta($foliot_detalle,$id,$cantidad,$precio,$subtotal){
		$sql = "INSERT INTO detalleticket (foliot_detalle,id,cantidad,precio,subtotal) values ($foliot_detalle,$id,$cantidad,'$precio','$subtotal')";
		global $cnx;
		return $cnx->query($sql);
	}
	
	function getDetalleVenta($foliot_detalle){
		$sql = "SELECT p.descripcion as producto, vd.cantidad as cantidad, vd.precio as precio FROM detalleticket vd
		INNER JOIN producto p 
		ON vd.id = p.id
		WHERE foliot_detalle = $foliot_detalle";
		global $cnx;
		return $cnx->query($sql);
	}
	
	function ConsultaSesion($rol){
		$sql = "SELECT * FROM usuarios WHERE rol='$rol'";
		global $cnx;
		return $cnx->query($sql);
	}
	
}