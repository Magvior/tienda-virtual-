<?php
	ini_set('display_errors', 1);
	error_reporting(E_ALL);
	include('db.php');
	$id=$_POST['id'];
	$nombre=$_POST['nombre'];
	$cantidad=$_POST['cantidad'];
	$precio=$_POST['precio'];
	$tipo=$_POST['tipo'];
	$stmtUpd = $conexion->prepare("UPDATE producto SET nombre=?,cantidad = ?, precio=? WHERE id = ?");
	$stmtUpd->bind_param("siii",$nombre, $cantidad,$precio, $id);
	$stmtUpd->execute();
	$stmtUpd->close();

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
