<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta http-equiv="cache-control" content="max-age=0" />
    <meta http-equiv='cache-control' content='no-cache'>
    <meta http-equiv='expires' content='0'>
    <meta http-equiv='pragma' content='no-cache'>
    <link rel="stylesheet" href="../css/style.css">
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script language="javascript" src="../libs/menu.js" type="text/javascript"></script>
    
    <title>Menu</title>
</head>
<body>
<!------------------------------------------------------------------------------------->
    <div>
        <div class="titulobordeRedondo">
        <?php session_start();?>
            <h2 style="color: white; display: flex; align-items: center;"><img src="../img/perfil.png" width="25" height="25" style="margin-right: 5px;">
            <a href="../php/Form/cerrarsesion.php" style="margin-left: 10px; color: white; text-decoration: none;"><?php echo $_SESSION['nombre'].' '.$_SESSION['rol']?></a></h2>
            <div class="titulo">
                <h1>Farmacia FIC <img src="../img/logo_farmacia.png"  width="30" height="30"></h1>
            </div>
        </div>
    </div>
<br>
<div id="divMenu" class="contenedorPrincipal">
    <div class="tablaPrincipal">
        <div class="menuopciones">
            <a href="../php/Form/carrito.php?rol=<?php echo $_SESSION['rol']?>"><button id="btnregistrarventa"><img src="../img/carrito.png" width="90" height="90"><br>Registrar Venta</button></a>
            <a href="../php/Form/listventas.php?rol=<?php echo $_SESSION['rol'] ?>"><button id="btnreporte"><img src="../img/reporte.png" width="90" height="90"><br>Ventas</button></a>
            <a href="../php/Form/inventario.php?rol=<?php echo $_SESSION['rol']?>"><button id="btneliminar"><img src="../img/medicamento.png" width="90" height="90"><br>Inventario</button></a>
            <a href="../php/Form/empleados.php"><button id="btnregistrar"><img src="../img/empleado.png" width="90" height="90"><br>Empleados</button></a>
        </div>
        <br>
        <div id="alerta"></div>
    </div>
</div>
<center><img src="../img/logo-Fic.png"></center>
</body>
</html>