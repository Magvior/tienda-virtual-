<?php
	ini_set('display_errors', 1);
	error_reporting(E_ALL);
	include('db.php');
	$nombre=$_POST['nombre'];
	$cantidad=$_POST['cantidad'];
	$precio=$_POST['precio'];
	$tipo=$_POST['tipo'];
	$usuario_id=$_POST['usuario_id'];
	
	$consulta = "INSERT INTO `producto` (`nombre`, `cantidad`, `precio`,`usuario_id`,`tipo`) VALUES ('$nombre', '$cantidad', '$precio', '$usuario_id','$tipo');";
	$resultado=mysqli_query($conexion,$consulta) or die ("error de Registro");
	echo "registro exitoso";
	if($tipo == 'GASEOSA')
		header('location:regis_gaseosa.php');
	else 
		if($tipo == 'GALLETA')
			header('location:regis_galleta.php');
		else
			if($tipo == 'DULCE')
				header('location:regis_dulce.php');
			else
				header('location:regis_snack.php');

	mysqli_close($conexion);
?>
