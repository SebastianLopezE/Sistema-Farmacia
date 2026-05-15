<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<title>Modificar Empleado</title>
	<link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/nuevo.css">
</head>
<body>
	<div class="contenedor">
		<h2>Nuevo Empleado</h2>
		<form action="modificarempleado.php" method="POST">
			<div class="form-group">
				<input type="text" name="numempleado" placeholder="numempleado" class="input__text">
				<input type="text" name="nombre" placeholder="nombre" class="input__text">
			</div>
			<div class="form-group">
				<input type="text" name="apellidopat" placeholder="apellidopat" class="input__text">
				<input type="text" name="apellidomat" placeholder="apellidomat" class="input__text">
			</div>
			<div class="form-group">
				<input type="text" name="correo" placeholder="correo" class="input__text">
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