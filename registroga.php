<?php
	 ini_set('display errors', 1);
	 error_reporting(E_ALL);
	 
	 include('db.php');
	 
	 $nombreb=$_POST['nom_producto'];
	 $cantidad=$_POST['cantidad'];
	 $precio=$_POST['precio'];
	 $distribuidora=$_POST['Distribuidora'];
	 
	 
	 $consulta = "INSERT INTO `gaseosas` (`nom_producto`, `cantidad`, `precio`,`Distribuidora`) VALUES ('$nombreb', ' $cantidad', '$precio', '$distribuidora');";
	 $resultado=mysqli_query($conexion,$consulta) or die ("error de Registro");
	 echo "registro exitoso";
	 mysqli_close($conexion);
	 
?>
<html>
<p class="azul">Para volver a la pagina de registro <a class="negro" href=elegirprod.html>clik aqui</a></p>
</html>