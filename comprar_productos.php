<?php
include('db.php');

$usuario_id = $_SESSION['usuario_id'] ?? null;
$fecha = $_POST['fecha'] ?? date('Y-m-d');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['producto_id'], $_POST['cantidad'])) {
    $producto_id = (int)$_POST['producto_id'];
    $cantidad = (int)$_POST['cantidad'];

    $stmt = $conexion->prepare("SELECT * FROM producto WHERE id = ?");
    $stmt->bind_param("i", $producto_id);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res && $res->num_rows > 0) {
        $producto = $res->fetch_assoc();
        $precio_unitario = $producto['precio'];
        $precio_total = $precio_unitario * $cantidad;
        $cantidad_nueva = $producto['cantidad'] - $cantidad;

        $stmtVenta = $conexion->prepare("INSERT INTO venta (producto_id, cantidad, precio_unitario, precio_total, cliente_id, fecha) VALUES (?, ?, ?, ?, ?, ?)");
        $stmtVenta->bind_param("iiidds", $producto_id, $cantidad, $precio_unitario, $precio_total, $usuario_id, $fecha);
        $stmtVenta->execute();
        $stmtVenta->close();

        $stmtUpd = $conexion->prepare("UPDATE producto SET cantidad = ? WHERE id = ?");
        $stmtUpd->bind_param("ii", $cantidad_nueva, $producto_id);
        $stmtUpd->execute();
        $stmtUpd->close();

        header("Location: ".$_SERVER['PHP_SELF']."?fecha=".$fecha);
        exit;
    } else {
        $error = "Producto no encontrado.";
    }
}

$gaseosas = $conexion->query('SELECT producto.*, vendedor.nombre_negocio 
    FROM producto, vendedor, usuarios 
    WHERE producto.usuario_id = vendedor.usuario_id 
    AND vendedor.usuario_id = usuarios.id 
    AND tipo="GASEOSA" ORDER BY id ASC');
$galletas = $conexion->query('SELECT producto.*, vendedor.nombre_negocio 
    FROM producto, vendedor, usuarios 
    WHERE producto.usuario_id = vendedor.usuario_id 
    AND vendedor.usuario_id = usuarios.id 
    AND tipo="GALLETA" ORDER BY id ASC');
$dulces = $conexion->query('SELECT producto.*, vendedor.nombre_negocio 
    FROM producto, vendedor, usuarios 
    WHERE producto.usuario_id = vendedor.usuario_id 
    AND vendedor.usuario_id = usuarios.id 
    AND tipo="DULCE" ORDER BY id ASC');
$snacks = $conexion->query('SELECT producto.*, vendedor.nombre_negocio 
    FROM producto, vendedor, usuarios 
    WHERE producto.usuario_id = vendedor.usuario_id 
    AND vendedor.usuario_id = usuarios.id 
    AND tipo="SNACK" ORDER BY id ASC');

$stmtVentas = $conexion->prepare("SELECT v.*, p.nombre 
    FROM venta v 
    INNER JOIN producto p ON v.producto_id = p.id 
    WHERE v.cliente_id = ? AND v.fecha = ? 
    ORDER BY v.id ASC");
$stmtVentas->bind_param("is", $usuario_id, $fecha);
$stmtVentas->execute();
$ventas = $stmtVentas->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Compra de Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-3">
    <h3 class="text-center mb-3">COMPRA DE PRODUCTOS</h3>
    <div class="row">
        <div class="col-md-6">
            <div class="accordion" id="accordionExample">

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            <img src="gaseosa.jpg" width="50px" height="50px"> Gaseosas
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <table class="table table-sm">
                                <thead>
                                    <tr class="table-dark">
                                        <th>Id</th><th>Nombre</th><th>Cantidad</th><th>Precio</th><th>Agencia</th><th>Op.</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php while($row = $gaseosas->fetch_assoc()) { ?>
                                    <tr>
                                        <td><?= $row['id'] ?></td>
                                        <td><?= htmlspecialchars($row['nombre']) ?></td>
                                        <td><?= $row['cantidad'] ?></td>
                                        <td><?= $row['precio'] ?></td>
                                        <td><?= htmlspecialchars($row['nombre_negocio']) ?></td>
                                        <td><button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalG<?= $row['id'] ?>">+</button></td>
                                    </tr>
                                    <div class="modal fade" id="modalG<?= $row['id'] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header"><h5 class="modal-title">Comprar Producto</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                                <div class="modal-body">
                                                    <form method="POST" action="<?= $_SERVER['PHP_SELF'] ?>">
                                                        <div class="form-floating mb-3">
                                                            <input type="number" class="form-control form-control-sm" name="cantidad" value="1" min="1" max="<?= $row['cantidad'] ?>">
                                                            <label>Cantidad</label>
                                                            <input type="hidden" name="producto_id" value="<?= $row['id'] ?>">
                                                        </div>
                                                        <input type="hidden" name="fecha" value="<?= $fecha ?>">
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                            <button type="submit" class="btn btn-primary">Comprar</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            <img src="galletas.png" width="50px" height="50px"> Galletas
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <table class="table table-sm">
                                <thead>
                                    <tr class="table-dark">
                                        <th>Id</th><th>Nombre</th><th>Cantidad</th><th>Precio</th><th>Agencia</th><th>Op.</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php while($row = $galletas->fetch_assoc()) { ?>
                                    <tr>
                                        <td><?= $row['id'] ?></td>
                                        <td><?= htmlspecialchars($row['nombre']) ?></td>
                                        <td><?= $row['cantidad'] ?></td>
                                        <td><?= $row['precio'] ?></td>
                                        <td><?= htmlspecialchars($row['nombre_negocio']) ?></td>
                                        <td><button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalGa<?= $row['id'] ?>">+</button></td>
                                    </tr>
                                    <div class="modal fade" id="modalGa<?= $row['id'] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header"><h5 class="modal-title">Comprar Producto</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                                <div class="modal-body">
                                                    <form method="POST" action="<?= $_SERVER['PHP_SELF'] ?>">
                                                        <div class="form-floating mb-3">
                                                            <input type="number" class="form-control form-control-sm" name="cantidad" value="1" min="1" max="<?= $row['cantidad'] ?>">
                                                            <label>Cantidad</label>
                                                            <input type="hidden" name="producto_id" value="<?= $row['id'] ?>">
                                                        </div>
                                                        <input type="hidden" name="fecha" value="<?= $fecha ?>">
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                            <button type="submit" class="btn btn-primary">Comprar</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            <img src="dulce.jpg" width="50px" height="50px"> Dulces
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <table class="table table-sm">
                                <thead>
                                    <tr class="table-dark">
                                        <th>Id</th><th>Nombre</th><th>Cantidad</th><th>Precio</th><th>Agencia</th><th>Op.</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php while($row = $dulces->fetch_assoc()) { ?>
                                    <tr>
                                        <td><?= $row['id'] ?></td>
                                        <td><?= htmlspecialchars($row['nombre']) ?></td>
                                        <td><?= $row['cantidad'] ?></td>
                                        <td><?= $row['precio'] ?></td>
                                        <td><?= htmlspecialchars($row['nombre_negocio']) ?></td>
                                        <td><button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalD<?= $row['id'] ?>">+</button></td>
                                    </tr>
                                    <div class="modal fade" id="modalD<?= $row['id'] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header"><h5 class="modal-title">Comprar Producto</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                                <div class="modal-body">
                                                    <form method="POST" action="<?= $_SERVER['PHP_SELF'] ?>">
                                                        <div class="form-floating mb-3">
                                                            <input type="number" class="form-control form-control-sm" name="cantidad" value="1" min="1" max="<?= $row['cantidad'] ?>">
                                                            <label>Cantidad</label>
                                                            <input type="hidden" name="producto_id" value="<?= $row['id'] ?>">
                                                        </div>
                                                        <input type="hidden" name="fecha" value="<?= $fecha ?>">
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                            <button type="submit" class="btn btn-primary">Comprar</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingFour">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                            <img src="snacks.jpg" width="50px" height="50px"> Snacks
                        </button>
                    </h2>
                    <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <table class="table table-sm">
                                <thead>
                                    <tr class="table-dark">
                                        <th>Id</th><th>Nombre</th><th>Cantidad</th><th>Precio</th><th>Agencia</th><th>Op.</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php while($row = $snacks->fetch_assoc()) { ?>
                                    <tr>
                                        <td><?= $row['id'] ?></td>
                                        <td><?= htmlspecialchars($row['nombre']) ?></td>
                                        <td><?= $row['cantidad'] ?></td>
                                        <td><?= $row['precio'] ?></td>
                                        <td><?= htmlspecialchars($row['nombre_negocio']) ?></td>
                                        <td><button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalS<?= $row['id'] ?>">+</button></td>
                                    </tr>
                                    <div class="modal fade" id="modalS<?= $row['id'] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header"><h5 class="modal-title">Comprar Producto</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                                <div class="modal-body">
                                                    <form method="POST" action="<?= $_SERVER['PHP_SELF'] ?>">
                                                        <div class="form-floating mb-3">
                                                            <input type="number" class="form-control form-control-sm" name="cantidad" value="1" min="1" max="<?= $row['cantidad'] ?>">
                                                            <label>Cantidad</label>
                                                            <input type="hidden" name="producto_id" value="<?= $row['id'] ?>">
                                                        </div>
                                                        <input type="hidden" name="fecha" value="<?= $fecha ?>">
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                            <button type="submit" class="btn btn-primary">Comprar</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div class="col-md-6">
            <h4 class="text-center">Ventas del <?= htmlspecialchars($fecha) ?></h4>
            <form method="POST" action="<?= $_SERVER['PHP_SELF'] ?>">
                <div class="row mb-3">
                    <div class="col-10">
                        <input type="date" class="form-control form-control-sm" name="fecha" value="<?= htmlspecialchars($fecha) ?>">
                    </div>
                    <div class="col-2">
                        <button type="submit" class="btn btn-primary w-100">Buscar</button>
                    </div>
                </div>
            </form>
            <table class="table table-sm">
                <thead>
                    <tr class="table-dark">
                        <th>ID</th>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio Unit.</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                $total = 0;
                    if($ventas && $ventas->num_rows > 0) {
                        while($v = $ventas->fetch_assoc()) {
                            $total = $total+ $v['precio_total'];
                ?>
                    <tr>
                        <td><?= $v['id'] ?></td>
                        <td><?= htmlspecialchars($v['nombre']) ?></td>
                        <td><?= $v['cantidad'] ?></td>
                        <td><?= $v['precio_unitario'] ?></td>
                        <td class="text-end"><?= $v['precio_total'] ?></td>
                    </tr>
                <?php
                        }?>
                    <tr>
                        <td colspan="4">Total</td>
                        <td class="text-end"><?= $total ?></td>
                    </tr>
                <?php
                    } 
                    else 
                    { ?>
                        <tr><td colspan="5" class="text-center">No hay ventas para este día</td></tr>
                <?php
                    }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
