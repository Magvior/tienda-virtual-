<?php
	$inc= include('db.php');
?>

<style type="text/css">
body,td,th {
	font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
	font-size: 14px;
	color: #FFF;
}
body {
	background-image: url(vendedor.jpg);
	background-size: 100% 100%;
	background-attachment: fixed;
}
</style>
<div class="row">
  <div class="col-md-6 text-center">
    <form action="registroga.php" method="POST">
      <h5 class="text-primary">Indica todos los datos del producto que deseas publicar</h5>
      <h4 class="text-primary">Datos del producto</h4>
      <input type="text" name="nombre" placeholder="Nombre del producto" class="form-control mb-2">
      <input type="number" name="cantidad" placeholder="Cantidad" class="form-control mb-2">
      <input type="number" name="precio" placeholder="Precio" class="form-control mb-2">
      <input type="hidden" name="tipo" class="form-control mb-2" value="GALLETA">

      <?php
            if (isset($_SESSION['usuario_id'])) {
              ?>
                <input type="hidden" name="usuario_id" class="form-control mb-2" value="<?php echo $_SESSION['usuario_id']; ?>">
              <?php
            }
        ?>
      <button type="submit" class="btn btn-primary">Agregar Producto</button>
    </form>
  </div>
  <div class="col-md-6 text-center">
    <table class="table table-sm">
    <thead>
      <tr class="table-dark">
        <th>Id</th>
        <th>Nombre</th>
        <th>Cantidad</th>
        <th>Precio</th>
        <th>Agencia</th>
      </tr>
    </thead>  
    <tbody>
      <?php
        $consulta = 'SELECT producto.*, vendedor.nombre_negocio FROM producto, vendedor, usuarios WHERE producto.usuario_id = usuarios.id and usuarios.id = vendedor.usuario_id and producto.tipo="GALLETA" AND usuarios.id='.$_SESSION['usuario_id'].' order by id asc';
        $resultado = mysqli_query($conexion,$consulta);
        if ($resultado) {
          while ($row = $resultado->fetch_array()) {
            $id = $row['id'];
            $nombre = $row['nombre'];
            $cantidad= $row['cantidad'];
            $precio = $row['precio'];
            $nombre_negocio = $row['nombre_negocio'];
        ?>
          <tr>
            <td><?php echo $id; ?></td>
            <td><?php echo $nombre; ?></td>
            <td><?php echo $cantidad ?></td>
            <td><?php echo $precio ?></td>
            <td><?php echo $nombre_negocio?></td>
    
        <?php
          }
        }
			?>
    </tbody>
    </table>
  </div>
</div>