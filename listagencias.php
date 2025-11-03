<?php
	 
$inc= include('db.php');
	 
if ($inc) {
	$consulta = "SELECT * FROM vendedor";
	$resultado = mysqli_query($conexion,$consulta);
	if ($resultado) {
		while ($row = $resultado->fetch_array()) {
	    
	    $nombre = $row['nombre'];
        $email= $row['contrasena'];
	    $telefono = $row['telefono'];
	    $nombre_negocio = $row['nombre_negocio'];
        $direccion = $row['direccion_negocio'];
        $nro_productos = $row['nro_productos'];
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
	background-image: url(ultimo.jpg);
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
        <a href="#" class="logo nav-link">Agencias Disponibles </a>
        <button class="nav-toggle">
        	<i class="fas fa-bars"></i>
        </button>
        	<ul class="nav-menu">
            	<li class="nav-menu-item">
                	<a href="index.html" target="_self" class="nav-menu-link nav-link">Pag principal</a>
                </li>
            	<li class="nav-menu-item">
                	<a href="clientes_regist.php" target="_self" class="nav-menu-link nav-link">Clientes Resgistrados</a>
                </li>
                <li class="nav-menu-item">
                	<a href="prodisponibles.html" target="_self" class="nav-menu-link nav-link">Productos Disponibles</a>
                </li>
                              
                <li class="nav-menu-item">
                	<a href="ingresocli.php" target="_self" class="nav-menu-link nav-link">Atras</a>
                </li>
               </ul>
              </nav>
             </header>
            
    </td>
  </tr>
        <div>
        	<h2> Agencia <?php echo $nombre_negocio; ?></h2>
        	<div>
        		<p>
        			<b>Correo </b> <?php echo $email ?><br>
                    <b>Telefono: </b> <?php  echo$telefono ?><br>
        		    <b>Propietario del negocio: </b> <?php echo $nombre ?><br>
        		    <b>Direccion: </b> <?php echo $direccion ?><br>
                    <b>Cuantos productos ofrece: </b> <?php echo $nro_productos?><br>
        		</p>
        	</div>
        </div> 
	    <?php
	    }
	}
}
?>
</tr>
  <tr>
    <td colspan="2" align="center" valign="top"><img src="logo app encuentraloaqqui.jpg" width="28" height="38" alt="logo" />Alizon Achacollo &copy; 2022 Todos los Derechos Reservados<img src="logo app encuentraloaqqui.jpg" width="28" height="38" alt="logo" /></td>
  </tr>
</table>
</body>
</html>