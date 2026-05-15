<?php
	include_once '../Clases/conexion.php';

	$sentencia_select=$con->prepare('SELECT det.foliot,det.foliot_detalle,det.id,det.cantidad,det.precio,det.subtotal,tic.fecha from detalleticket as det inner join ticketfolio as tic');
	$sentencia_select->execute();
	$resultado=$sentencia_select->fetchAll();

	require_once '../../Config/conexion.php';
	require_once '../../Model/Producto.php';
	$objProducto = new Producto();
	$rol=$_GET['rol'];
	$resultado_rol = $objProducto->ConsultaSesion($rol);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/nuevo.css">
    
    <title>Menu</title>
</head>
<body>
    <div>
        <div class="titulobordeRedondo">
            <div class="titulo">
                <h1>Farmacia Fic</h1>
            </div>
        </div>
    </div>
<br>
<div class="contenedor">
		<h1>Lista de Ventas</h1>
		<div class="barra__buscador">

		</div>
		<table>
			<tr class="head">
                <td>foliot</td>
				<td>foliot_detalle</td>
				<td>id_producto</td>
				<td>cantidad</td>
				<td>precio</td>
				<td>subtotal</td>
				<td>fecha-hora</td>
			</tr>
			<?php foreach($resultado as $fila):?>
				<tr >
                    <td><?php echo $fila['foliot']; ?></td>
					<td><?php echo $fila['foliot_detalle']; ?></td>
					<td><?php echo $fila['id']; ?></td>
					<td><?php echo $fila['cantidad']; ?></td>
					<td><?php echo $fila['precio']; ?></td>
					<td><?php echo $fila['subtotal']; ?></td>
					<td><?php echo $fila['fecha']; ?></td>
				</tr>
			<?php endforeach ?>

		</table>
		<br>
		<br>
		<!-- <a href="../menu.php" class="btn1 btn_regresar">Regresar</a> -->

		<?php 
			foreach($resultado_rol as $fila)
			{
				$rol=$fila['rol'];
			}

			if($rol=='vendedor')
			{
				echo '<a href="../menu-vendedor.php" class="btn1 btn_regresar">Regresar</a>';
			}
			else{
				echo '<a href="../menu.php" class="btn1 btn_regresar">Regresar</a>';
			}
		?>
	</div>
<!--MODAl -->
<div id ="modal-principal"></div>
</body>
</html>