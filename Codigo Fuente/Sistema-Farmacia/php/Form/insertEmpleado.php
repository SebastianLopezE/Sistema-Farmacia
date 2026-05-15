<?php 
	include_once '../Clases/conexion.php';
	
	if(isset($_POST['guardar'])){
		$nombre = $_POST['nombre'];
		$apellidopat = $_POST['apellidopat'];
		$apellidomat = $_POST['apellidomat'];
		$correo = $_POST['correo'];
		$telefono = $_POST['telefono'];

		if(!empty($nombre) && !empty($apellidopat) && !empty($apellidomat) && !empty($correo) && !empty($telefono) ){
			if(!filter_var($nombre)){
				echo "<script> alert('nombre no valido');</script>";
			}else{
				$consulta_insert=$con->prepare('INSERT INTO empleados(nombre,apellidopat,apellidomat,correo,telefono) VALUES(:nombre,:apellidopat,:apellidomat,:correo,:telefono)');
				$consulta_insert->execute(array(
					':nombre' =>$nombre,
					':apellidopat' =>$apellidopat,
					':apellidomat' =>$apellidomat,
					':correo' =>$correo,
					':telefono' =>$telefono,
				));
				header('Location: empleados.php');
			}
		}else{
			echo "<script> alert('Los campos estan vacios');</script>";
		}

	}


?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<title>Nuevo Empleado</title>
	<link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/nuevo.css">
</head>
<body>
	<div class="contenedor">
		<h2>Nuevo Empleado</h2>
		<form action="" method="post">
			<div class="form-group">
				<input type="text" name="nombre" placeholder="nombre" class="input__text">
				<input type="text" name="apellidopat" placeholder="apellidopat" class="input__text">
			</div>
			<div class="form-group">
				<input type="text" name="apellidomat" placeholder="apellidomat" class="input__text">
				<input type="text" name="correo" placeholder="correo" class="input__text">
			</div>
			<div class="form-group">
				<input type="text" name="telefono" placeholder="telefono" class="input__text">
			</div>
			<div class="btn__group">
				<a href="empleados.php" class="btn btn__danger">Cancelar</a>
				<input type="submit" name="guardar" value="Guardar" class="btn btn__primary">
			</div>
		</form>
	</div>
</body>
</html>
