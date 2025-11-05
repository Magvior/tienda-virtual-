<?php
	ini_set('display errors', 1);
	error_reporting(E_ALL);
	
	include('db.php');
	
	$nombre=$_POST['nombre'];
	$telefono=$_POST['telefono'];
	$nombre_tienda=$_POST['nombre_tienda'];
	$direccion=$_POST['direccion'];
	$correo=$_POST['correo'];
	$usuario=$_POST['usuario'];
	$clave=$_POST['clave'];
	$rol='CLIENTE';
	$consulta1 = "INSERT INTO usuarios (usuario, clave,producto,rol) VALUES (?, ?, ?, ?)";
	$stmt1 = $conexion->prepare($consulta1);
	$stmt1->bind_param("ssss", $usuario, $clave,$nombre_tienda,$rol);
	if ($stmt1->execute())
		$usuario_id = $conexion->insert_id; 
	
	$consulta = "INSERT INTO `cliente` (`nombre`, `telefono`, `nombre_tienda`,`direccion`,`correo`,`usuario_id`) VALUES ('$nombre','$telefono','$nombre_tienda','$direccion','$correo','$usuario_id');";
	$resultado=mysqli_query($conexion,$consulta) or die ("error de Registro");
	echo "registro exitoso";
	header("location:index.php");
	mysqli_close($conexion);
?>
<html>
<p class="azul">ingresa a tu cuenta aqui <a class="negro" href=ingrecliente.html>Accede a tu cuenta</a></p>
</html>
