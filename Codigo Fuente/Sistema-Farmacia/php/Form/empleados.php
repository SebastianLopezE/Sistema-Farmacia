<?php
	include_once '../Clases/conexion.php';

	$sentencia_select=$con->prepare('SELECT * FROM empleados ORDER BY nombre DESC');
	$sentencia_select->execute();
	$resultado=$sentencia_select->fetchAll();

	// metodo buscar
	if(isset($_POST['btn_buscar'])){
		$buscar_text=$_POST['buscar'];
		$select_buscar=$con->prepare('SELECT * FROM empleados WHERE numempleado LIKE :campo OR nombre LIKE :campo;');

		$select_buscar->execute(array(':campo' =>"%".$buscar_text."%"));

		$resultado=$select_buscar->fetchAll();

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
		<h1>Empleados</h1>
		<div class="barra__buscador">
			<form action="" class="formulario" method="post">
				<input type="text" name="buscar" placeholder="Buscar NumEmpleado o Nombre" 
				value="<?php if(isset($buscar_text)) echo $buscar_text; ?>" class="input__text">
				<input type="submit" class="btn" name="btn_buscar" value="Buscar">
				<a href="InsertEmpleado.php" class="btn btn__nuevo">Nuevo</a>
			</form>
		</div>
		<table>
			<tr class="head">
				<td>NumEmpleado</td>
				<td>Nombre</td>
				<td>Apellido Paterno</td>
				<td>Apellido Materno</td>
				<td>Correo</td>
                <td>Celular</td>
				<td colspan="2">Acción</td>
			</tr>
			<?php foreach($resultado as $fila):?>
				<tr >
					<td><?php echo $fila['numempleado']; ?></td>
					<td><?php echo $fila['nombre']; ?></td>
					<td><?php echo $fila['apellidopat']; ?></td>
					<td><?php echo $fila['apellidomat']; ?></td>
					<td><?php echo $fila['correo']; ?></td>
                    <td><?php echo $fila['telefono']; ?></td>
					<td>
						<a href="modEmpleado.php?numempleado=<?php echo $fila['numempleado']; ?>&nombre=<?php echo $fila['nombre']; ?>
						&apellidopat=<?php echo $fila['apellidopat']; ?>&apellidomat=<?php echo $fila['apellidomat']; ?>&correo=<?php echo $fila['correo']; ?>
						&telefono=<?php echo $fila['telefono']; ?>"  class="btn__update" >Modificar</a>
					</td>
					<td><a href="consulta.php?opcion=1&numempleado=<?php echo $fila['numempleado']; ?>" class="btn__delete">Eliminar</a></td>
				</tr>
			<?php endforeach ?>

		</table>
		<br>
		<br>
		<a href="../menu.php" class="btn1 btn_regresar">Regresar</a>
	</div>
<!--MODAl -->
<div id ="modal-principal"></div>
</body>
</html>