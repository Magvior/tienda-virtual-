<?php
	ini_set('display_errors', 1);
	error_reporting(E_ALL);
	$usuario=$_POST['usuario'];
	$clave=$_POST['clave'];
	session_start();
	include('db.php');
	$consulta="SELECT * FROM usuarios WHERE usuario='$usuario' and clave='$clave'";
	$resultado=mysqli_query($conexion,$consulta);
	$filas=mysqli_num_rows($resultado);
	if ($filas){
		$fila = mysqli_fetch_assoc($resultado);
		$_SESSION['rol'] = $fila['rol'];
		$_SESSION['usuario_id'] = $fila['id'];
		$_SESSION['usuario'] = $fila['usuario'];
		header("location:registrosa.php");
		exit();
	}else{
		?>
        <?php
		include("index.html");
		?>
        <h4 class="text-danger text-center">ERROR EN LA VALIDACION</h4>
        <h5 class="text-danger text-center">por favor verifique sus datos</h5>
		<?php
	}
	mysqli_free_result($resultado);
	mysqli_close($conexion);
?>