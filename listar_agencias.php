<?php
	$inc= include('db.php');
?>
<div class="container">
	<h5 class="text-center mt-3 mb-3">LISTAR AGENCIAS</h5>
	<table class="table table-striped table-info">
		<tr>
			<th>Nombre Agencia</th>
			<th>Propietario</th>
			<th>Telefono</th>
			<th>Direccion</th>
			<th>Correo</th>
			<th>Productos Ofrecidos</th>
		</tr>
			<?php
				if ($inc) {
					$consulta = "SELECT * FROM vendedor order by id asc";
					$resultado = mysqli_query($conexion,$consulta);
					if ($resultado) {
						while ($row = $resultado->fetch_array()) {
							$nombre = $row['nombre'];
							$email= $row['correo'];
							$telefono = $row['telefono'];
							$nombre_negocio = $row['nombre_negocio'];
							$direccion = $row['direccion_negocio'];
							$nro_productos = $row['nro_producto'];
			?>
		<tr>
			<td><?php echo $nombre_negocio; ?></td>
			<td><?php echo $nombre; ?></td>
			<td><?php echo $telefono ?></td>
			<td><?php echo $direccion ?></td>
			<td><?php echo $email?></td>
			<td><?php echo $nro_productos?></td>
		</tr> 
			<?php
						}
					}
				}
			?>
	</table>
</div>