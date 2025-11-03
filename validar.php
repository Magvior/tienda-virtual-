<?php
	 ini_set('display errors', 1);
	 error_reporting(E_ALL);
	 
	 
	 $usuario=$_POST['usuario'];
	 $contrase=$_POST['contrase'];
	session_start();
	$_SESSION['usuario']=$usuario;
	
	include('db.php');
	
	$consulta="SELECT*FROM usuarios WHERE usuario='$usuario' and contrase='$contrase'";
	$resultado=mysqli_query($conexion,$consulta);
	
	
	$filas=mysqli_num_rows($resultado);
	
	if ($filas){
		
		header("location:registrosa.php");
				
	}else{
		?>
        <?php
		include("index.html");
		?>
        <h1 class="bad">ERROR EN LA VALIDACION</h1>
        <h2 class="bad">por favor verifique sus datos</h2>
		<?php
	}
	mysqli_free_result($resultado);
	mysqli_close($conexion);
	
	 
	 
	 



?>