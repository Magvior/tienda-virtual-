<?php
	 ini_set('display errors', 1);
	 error_reporting(E_ALL);
	 
	 include('db.php');
	 
	 $nombre=$_POST['nombre'];
	 $contrasena=$_POST['contrasena'];
	 $telefono=$_POST['telefono'];
	 $nombre_tienda=$_POST['nombre_tienda'];
	 $direccion=$_POST['direccion'];
	 $correo=$_POST['correo'];
	 
	 
	 $consulta = "INSERT INTO `cliente` (`nombre`, `contrasena`,`telefono`, `nombre_tienda`,`direccion`,`correo`) VALUES ('$nombre','$contrasena','$telefono','$nombre_tienda','$direccion','$correo');";
	 $resultado=mysqli_query($conexion,$consulta) or die ("error de Registro");
	 echo "registro exitoso";
	 
	
	
	 mysqli_close($conexion);

?>
<html>
<p class="azul">ingresa a tu cuenta aqui <a class="negro" href=ingrecliente.html>Accede a tu cuenta</a></p>
</html>
