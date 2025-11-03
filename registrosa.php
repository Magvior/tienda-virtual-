
<?php
	 ini_set('display errors', 1);
	 error_reporting(E_ALL);
	 
	 include('db.php');
	 
session_start();
$usuario=$_SESSION['usuario'];

	echo " ACABAS DE ACCEDER A TU CUENTA";

?>
<?php
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>
	<link rel="stylesheet" href="style.css">
     <link rel="stylesheet" href="styleform.css">
    <script
	src="https://kit.fontawesome.com/7e5b2d153f.js" crossorigin="anonymous"></script>
    <script defer src= "index.js"></script>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>abastovirtual</title>
<style type="text/css">

.nav li ul{
	display:none;
	
}
.nav li:hover>ul{
	display:block;
}
.nav li ul li{
	position:relative;
}

body,td,th {
	font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
	font-size: 14px;
	color: #000;
}
body {
	background-image: url(empresa.webp);
	background-size: 100% 100%;
	background-attachment: fixed;
	text-align: center;
}
.TIUTLO {
	color:magenta;
}
.TIUTLO {
	font-size: 36px;
}
.TIUTLO .TIUTLO {
	font-family: "Lucida Sans Unicode", "Lucida Grande", sans-serif;
}
</style>
</style>
</head>

<body>
<table width="1024" border="0" align="center" cellpadding="0" cellspacing="10">
 
  <tr>
    <td colspan="2" align="left" valign="top">
    <header class ="header">
    	<nav class="nav">
        <a href="#" class="logo nav-link">Tu Agencia </a>
        <button class="nav-toggle">
        	<i class="fas fa-bars"></i>
        </button>
        	<ul class="nav-menu">
            	<li class="nav-menu-item">
                	<a href="index.html" target="_self" class="nav-menu-link nav-link">Pag principal</a>
                </li>
            	<li class="nav-menu-item">
                	<a href="clientes_regist.php" target="_self" class="nav-menu-link nav-link">Clientes Registrados</a>
                </li>
                <li class="nav-menu-item">
                	<a href="elegirprod.html" target="_self" class="nav-menu-link nav-link">Registra Productos</a>
                </li>
                              
                <li class="nav-menu-item">
                	<a href="listagen_ve.php" target="_self" class="nav-menu-link nav-link">Agencias Registradas</a>
                </li>
               </ul>
              </nav>
             </header>
            
    </td>
  </tr>
<body class="TIUTLO"><span class="TIUTLO"></span>
<table width="1000" border="1">
  <tr>
    <td width="510" bgcolor="#99FF99"><div>
<h1 class="bienvenido"> Bienvenid@ <?php echo $_SESSION['usuario']; ?> </h1>
</div></td>
    <td width="498" bgcolor="#99FF99"><h2>Informacion del usuario </h2></td>
    
  </tr>
   <?php 
   $usuario=$_SESSION['usuario'];
   $data=mysqli_query($conexion,"SELECT*FROM usuarios WHERE usuario ='$usuario'");
   while($consulta=mysqli_fetch_array($data)){ 
   ?>
 	<tr>
    <th bgcolor="#99FF99">Usuario:</th>
    <td bgcolor="#FFFF00"> <?php echo $consulta['usuario']; ?></td>
  	</tr>
    <tr>
    <th bgcolor="#99FF99">El nombre de tu agencia:</th>
    <td bgcolor="#FFFF00"> <?php echo $consulta['producto']; ?></td>
  	</tr>
    
    
    <?php
   		}
	?>
</table>
</tr>
  <tr>

  </tr>
</table>
</body>
</html>