<?php
	 ini_set('display errors', 1);
	 error_reporting(E_ALL);
	 
	 
	 $usuario=$_POST['nombre'];
	 $contrase=$_POST['contrasena'];
	session_start();
	$_SESSION['cliente']=$usuario;
	
	include('db.php');
	
	$consulta="SELECT*FROM  cliente WHERE nombre='$usuario' and contrasena='$contrase'";
	$resultado=mysqli_query($conexion,$consulta);
	
	
	$filas=mysqli_num_rows($resultado);
	
	if ($filas){
		
		header("location:ingresocli.php");
				
	}else{
		?>
        <?php
		include("ingrecliente.html");
		?>
        <h1 class="bad">ERROR EN LA VALIDACION</h1>
        <h2 class="bad">por favor verifique sus datos</h2>
		<?php
	}
	mysqli_free_result($resultado);
	mysqli_close($conexion);
	
	 
	 
	 



?>