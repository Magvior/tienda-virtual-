
<?php
  ini_set('display errors', 1);
  error_reporting(E_ALL);
  include('db.php');
  if (session_status() === PHP_SESSION_NONE) {
    session_start();
    
    $usuario=$_SESSION['usuario'];
  }
  
?>
<style type="text/css">
  body {
    background-image: url(empresa.webp);
    background-size: 100% 100%;
    background-attachment: fixed;
    text-align: center;
  }
</style>
<span class="badge text-bg-primary mb-3 mt-3">
  <?php echo " ACABAS DE ACCEDER A TU CUENTA";?>
</span>
<div class="container" style="padding-left: 10%;padding-right: 10%;">
  <table class="table table-success">
    <tr>
      <td class="table-active">
        <div>
          

          <h4 class="bienvenido"> Bienvenid@: <?php
            if (isset($_SESSION['usuario']))
              echo $_SESSION['usuario']; ?> </h4>
        </div>
      </td>
      <td class="table-active"><h4>Informacion del usuario </h4></td>
      
    </tr>
    <?php 
    if (isset($_SESSION['usuario'])) {
      $usuario=$_SESSION['usuario'];
      $data=mysqli_query($conexion,"SELECT usuario, clave,nombre_negocio FROM usuarios WHERE usuario ='$usuario'");
      while($consulta=mysqli_fetch_array($data)){ 
      ?>
      <tr>
        <th class="table-active">Usuario:</th>
        <td class="table-warning"> <?php echo $consulta['usuario']; ?></td>
        </tr>
        <tr>
        <th class="table-active">El nombre de tu agencia:</th>
        <td class="table-warning"> <?php echo $consulta['producto']; ?></td>
        </tr>
        
        
        <?php
        }
      }
    ?>
  </table>
</div>