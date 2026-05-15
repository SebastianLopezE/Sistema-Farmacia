<?php 
	include_once '../Clases/conexion.php';
	
	$rol=$_GET['rol'];
	if(isset($_POST['guardar'])){
		$Descripcion = $_POST['descripcion'];
		$Cantidad = $_POST['cantidad'];
		$Precio = $_POST['precio'];

		if(!empty($Descripcion) && !empty($Precio)){
            $consulta_insert=$con->prepare('INSERT INTO producto(descripcion,cantidad,precio) VALUES(:descripcion,:cantidad,:precio)');
            $consulta_insert->execute(array(
                ':descripcion' =>$Descripcion,
                ':cantidad' =>$Cantidad,
                ':precio' =>$Precio,
            ));
            header('Location: inventario.php?rol='. $rol);
		}else{
			echo "<script> alert('Los campos estan vacios');</script>";
		}
	}


?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<title>Nuevo Producto</title>
	<link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/nuevo.css">
</head>
<body>
	<div class="contenedor">
		<h2>Nuevo Producto</h2>
		<form action="" method="post">
            <div class="form-group">
				<input type="text" name="descripcion" placeholder="descripcion" class="input__text">
				<input type="text" name="cantidad" placeholder="cantidad" class="input__text">
			</div>
			<div class="form-group">
				<input type="text" name="precio" placeholder="precio" class="input__text">
			</div>
			<div class="btn__group">
				<?php $rol=$_GET['rol'];?>
				<a href="inventario.php?rol=<?php echo $rol?>" class="btn btn__danger">Cancelar</a>
				<input type="submit" name="guardar" value="Guardar" class="btn btn__primary">
			</div>
		</form>
	</div>
</body>
</html>
