<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
	<link href="css/estilos.css" rel="stylesheet" type="text/css" />
    <title>Document</title>
</head>
<body>
    <section class="form-container">
        <form action="php/login.php" method="POST">
            <div align="center" class="texto"><img src="img/imgusuario.png" width="120" height="120">
            <br><h2>Iniciar sesión</h2></div>
            <input type="text" name="email" placeholder="Correo Electronico" >
            <input type="password" name="password" id="" placeholder="Contraseña" >
            <div class="submit-group">
                <input type="submit" value="Inciar Sesion" class="botoniniciar">
            </div>
        </form>
    </section>
</body>
</html>