<?php
	include_once '../Clases/conexion.php';

	$sentencia_select=$con->prepare('SELECT id,descripcion,CASE WHEN cantidad > 0 THEN cantidad ELSE "Sin Stock" END AS cantidad,precio FROM producto');
	$sentencia_select->execute();
	$resultado=$sentencia_select->fetchAll();

	// metodo buscar
	if(isset($_POST['btn_buscar'])){
		$buscar_text=$_POST['buscar'];
		$select_buscar=$con->prepare('SELECT id,descripcion,CASE WHEN cantidad > 0 THEN cantidad ELSE "Sin Stock" END AS cantidad,precio FROM producto WHERE id = :campo OR descripcion = :campo;');

		$select_buscar->execute(array(':campo' => $buscar_text));

		$resultado=$select_buscar->fetchAll();

	}

	require_once '../../Config/conexion.php';
	require_once '../../Model/Producto.php';
	$objProducto = new Producto();
	$rol=$_GET['rol'];
	$resultado_rol = $objProducto->ConsultaSesion($rol);

	foreach($resultado_rol as $fila)
	{
		$rol=$fila['rol'];
	}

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
		<h1>Inventario</h1>
		<div class="barra__buscador">
			<form action="" class="formulario" method="post">
				<input type="text" name="buscar" placeholder="Buscar Id o Descripcion" 
				value="<?php if(isset($buscar_text)) echo $buscar_text; ?>" class="input__text">
				<input type="submit" class="btn" name="btn_buscar" value="Buscar">

				<?php if ($rol == 'admin') { ?>
					<a href="InsertProductos.php?rol=<?php echo $rol?>" class="btn btn__nuevo">Nuevo</a>
				<?php } ?>
				
			</form>
		</div>
		<table>
			<tr class="head">
				<td>ID</td>
				<td>Descripcion</td>
				<td>Cantidad</td>
				<td>Precio</td>
				<?php if ($rol == 'admin') { ?>
					<td colspan="2">Acción</td>
				<?php } ?>
			</tr>
			<?php foreach($resultado as $fila):?>
				<tr >
					<td><?php echo $fila['id']; ?></td>
					<td><?php echo $fila['descripcion']; ?></td>
					<td style="<?php echo ($fila['cantidad'] == 'Sin Stock') ? 'color: red;' : ''; ?>">
						<?php echo $fila['cantidad']; ?>
					</td>
					<td><?php echo $fila['precio']; ?></td>

					<?php if ($rol == 'admin') { ?>
						<td><a href="modproductosHTML.php?id=<?php echo $fila['id']; ?>&rol=<?php echo $rol?>" class="btn__update">Modificar</a></td>
						<td><a href="consulta.php?opcion=2&id=<?php echo $fila['id']; ?>&rol=<?php echo $rol?>" class="btn__delete">Eliminar</a></td>
					<?php } ?>
				</tr>
			<?php endforeach ?>

		</table>
		<br>
		<br>
		<?php 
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