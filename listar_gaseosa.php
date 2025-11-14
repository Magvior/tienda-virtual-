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
      <input type="hidden" name="tipo" class="form-control mb-2" value="GASEOSA">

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
        <th>Op.</th>
      </tr>
    </thead>  
    <tbody>
      <?php
        $consulta = 'SELECT producto.*, vendedor.nombre_negocio FROM producto, vendedor, usuarios WHERE producto.usuario_id = usuarios.id and usuarios.id = vendedor.usuario_id and producto.tipo="GASEOSA" AND usuarios.id='.$_SESSION['usuario_id'].' order by id asc';
        $resultado = mysqli_query($conexion,$consulta);
        if ($resultado) {
          while ($row = $resultado->fetch_array()) {
            $id = $row['id'];
            $nombre = $row['nombre'];
            $cantidad= $row['cantidad'];
            $precio = $row['precio'];
            $tipo = $row['tipo'];
            $nombre_negocio = $row['nombre_negocio'];
        ?>
          <tr>
            <td><?php echo $id; ?></td>
            <td><?php echo $nombre; ?></td>
            <td><?php echo $cantidad ?></td>
            <td><?php echo $precio ?></td>
            <td><?php echo $nombre_negocio?></td>
            <td>
              <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modal<?= $row['id'] ?>">Editar</button>
            </td>
            <div class="modal fade" id="modal<?= $row['id'] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
              <div class="modal-dialog">
                  <div class="modal-content">
                      <div class="modal-header">
                          <h5 class="modal-title">Actualizar Producto</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                          <form action="editar_producto.php" method="POST">
                              <div class="form-floating mb-3">
                                  <input type="text" class="form-control form-control-sm" name="nombre" value="<?= htmlspecialchars($nombre); ?>" min="1" required>
                                  <label>Nombre</label>
                                  </div>
                              <div class="form-floating mb-3">
                                  <input type="number" class="form-control form-control-sm" name="cantidad" value="<?= htmlspecialchars($cantidad); ?>" min="1" required>
                                  <label>Cantidad</label>
                              </div>
                              <div class="form-floating mb-3">
                                  <input type="number" class="form-control form-control-sm" name="precio" value="<?= htmlspecialchars($precio); ?>" min="1" required>
                                  <label>Precio</label>
                              </div>
                                <input type="text" name="id" value="<?= htmlspecialchars($id); ?>" min="1" required>
                                <input type="text" name="tipo" value="<?= htmlspecialchars($tipo); ?>" min="1" required>
                              <div class="modal-footer">
                                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                  <button type="submit" class="btn btn-primary">Guardar</button>
                              </div>
                          </form>
                      </div>
                  </div>
              </div>
          </div>
        <?php
          }
        }
			?>
    </tbody>
    </table>
  </div>
</div>