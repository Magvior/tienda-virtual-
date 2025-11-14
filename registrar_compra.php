<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include('db.php');

$producto_id = $_POST['producto_id'];
$cantidad = $_POST['cantidad'];
$cliente_id = $_POST['usuario_id'];

// 1️⃣ Obtenemos la información del producto
$consulta = "SELECT * FROM producto WHERE id = ?";
$stmt = $conexion->prepare($consulta);

if (!$stmt) {
    die("Error al preparar la consulta: " . $conexion->error);
}

$stmt->bind_param("i", $producto_id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado && $resultado->num_rows > 0) {
    $producto = $resultado->fetch_assoc();

    $precio_unitario = $producto['precio'];
    $precio_total = $cantidad * $precio_unitario;
    $cantidad_nueva = $producto['cantidad'] - $cantidad;

    if ($cantidad_nueva < 0) {
        die("Error: no hay suficiente stock disponible.");
    }

    // 2️⃣ Insertamos la venta con sentencia preparada
    $consultaVenta = "INSERT INTO venta 
        (producto_id, cantidad, precio_unitario, precio_total, cliente_id, fecha)
        VALUES (?, ?, ?, ?, ?, ?)";

    $stmtVenta = $conexion->prepare($consultaVenta);
    $fecha = date('Y-m-d');

    if (!$stmtVenta) {
        die("Error al preparar inserción de venta: " . $conexion->error);
    }

    $stmtVenta->bind_param("iiddis", $producto_id, $cantidad, $precio_unitario, $precio_total, $cliente_id, $fecha);
    $stmtVenta->execute();

    // 3️⃣ Actualizamos el stock del producto
    $consultaUpdate = "UPDATE producto SET cantidad = ? WHERE id = ?";
    $stmtUpdate = $conexion->prepare($consultaUpdate);
    $stmtUpdate->bind_param("ii", $cantidad_nueva, $producto_id);
    $stmtUpdate->execute();

    // 4️⃣ Cerramos y redirigimos
    $stmtVenta->close();
    $stmtUpdate->close();
    $stmt->close();
    mysqli_close($conexion);
	$fecha = date('Y-m-d');
	header("Location: comprar_producto.php?fecha=" . urlencode($fecha));
    exit;
} else {
    echo "Producto no encontrado.";
}
?>