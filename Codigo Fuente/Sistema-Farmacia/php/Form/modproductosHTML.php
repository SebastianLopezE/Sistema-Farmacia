<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<title>Modificar Producto</title>
	<link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/nuevo.css">
</head>
<body>
	<div class="contenedor">
		<h2>Modificar Producto</h2>
		<form action="modificarproducto.php?id=<?php echo $_GET['id'];?>&rol=<?php echo $_GET['rol'];?>" method="POST">
            <div class="form-group">
				<input type="text" name="descripcion" placeholder="descripcion" class="input__text">
				<input type="text" name="cantidad" placeholder="cantidad" class="input__text">
			</div>
			<div class="form-group">
				<input type="text" name="precio" placeholder="precio" class="input__text">
			</div>
			<div class="btn__group">
				<a href="inventario.php?rol=<?php echo $_GET['rol'];?>" class="btn btn__danger">Cancelar</a>
				<input type="submit" name="guardar" value="Guardar" class="btn btn__primary">
			</div>
		</form>
	</div>
</body>
</html>