
<?php
	$inc= include('db.php');
?>
<div class="container">
	<h5 class="text-center mt-3 mb-3">CLIENTES REGISTRADOS</h5>
	<table class="table table-info table-striped">
		<tr>
			<th>ID:</th>
			<th>NOMBRE:</th>
			<th>NOMBRE TIENDA:</th>
			<th>TELEFONO:</th>
			<th>DIRECCION:</th>
			<th>CORREO ELECTRONICO:</th>
		</tr>
		<tr>
			<?php
				if ($inc) {
					$consulta = "SELECT * FROM cliente order by id asc";
					$resultado = mysqli_query($conexion,$consulta);
					if ($resultado) {
						while ($row = $resultado->fetch_array()) {
							$id = $row['id'];
							$nombre = $row['nombre'];
							$telefono = $row['telefono'];
							$nombre_tienda = $row['nombre_tienda'];
							$direccion = $row['direccion'];
							$correo = $row['correo'];
			?>
			<td><?php echo $id ?></td>
			<td><?php echo $nombre ?></td>
			<td><?php echo $nombre_tienda ?></td>
			<td><?php echo $telefono ?></td>
			<td><?php echo $direccion ?></td>
			<td><?php echo $correo?></td>
		</tr>
			<?php
						}
					}
				}
			?>
	</table>
</div>