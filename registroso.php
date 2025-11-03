<?php
	 ini_set('display errors', 1);
	 error_reporting(E_ALL);
	 
	 include('db.php');
	 
	 $nombre=$_POST['nombre'];
	 $telefono=$_POST['telefono'];
	 $nombre_negocio=$_POST['nombre_negocio'];
	 $direccion_negocio=$_POST['direccion_negocio'];
	 $correo=$_POST['correo'];
	 $nro_producto=$_POST['nro_producto'];

	
	 $consulta = "INSERT INTO `vendedor` ( `nombre`, `correo`,`telefono`, `nombre_negocio`, `direccion_negocio`, `nro_producto`) VALUES ('$nombre', '  $correo','$telefono', '$nombre_negocio', '$direccion_negocio', '$nro_producto');";
	 $resultado=mysqli_query($conexion,$consulta) or die ("error de Registro");
	 echo "registro exitoso, nos pondremos en contacto para verificar su informacion";
	// header("location:index.php");

	 mysqli_close($conexion);
	 

?>
<html>
<p class="azul">volver a la pagina principal <a class="negro" href=index.php>clik aqui</a></p>
</html>