<?php
	 ini_set('display errors', 1);
	 error_reporting(E_ALL);
	 
	 include('db.php');
	 
	 $nombre=$_POST['nombre'];
	 $contrasena=$_POST['contrasena'];
	 $telefono=$_POST['telefono'];
	 $nombre_negocio=$_POST['nombre_negocio'];
	 $direccion_negocio=$_POST['direccion_negocio'];
	 $nro_productos=$_POST['nro_productos'];
	 	 
	 $consulta = "INSERT INTO `vendedor` ( `nombre`, `contrasena`,`telefono`, `nombre_negocio`, `direccion_negocio`, `nro_productos`) VALUES ('$nombre', '  $contrasena','$telefono', '$nombre_negocio', '$direccion_negocio', '$nro_productos');";
	 $resultado=mysqli_query($conexion,$consulta) or die ("error de Registro");
	 echo "registro exitoso, nos pondremos en contacto para verificar su informacion";
	 mysqli_close($conexion);
	 

?>
<html>
<p class="azul">volver a la pagina principal <a class="negro" href=index.html>clik aqui</a></p>
</html>