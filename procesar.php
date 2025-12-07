<?php
// mostrar errores en pantalla mientras depuras (quítalo en producción)
ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Acceso inválido. Debes enviar el formulario.");
}

// Recibir y limpiar datos
$consumo = floatval($_POST['consumo'] ?? 0);
$precio = floatval($_POST['precio'] ?? 0);
$mantenimiento = floatval($_POST['mantenimiento'] ?? 0);
$alumbrado = floatval($_POST['alumbrado'] ?? 0);
$municipalidad = floatval($_POST['municipalidad'] ?? 0);
$fecha_emision = $_POST['fecha_emision'] ?? null;
$fecha_limite = $_POST['fecha_limite'] ?? null;

if ($consumo <= 0 || $precio <= 0) {
    die("Consumo y precio deben ser mayores a 0.");
}

// regla especial: tarifa extra si consumo > 1000
$precio_original = $precio;
if ($consumo > 1000) {
    $precio *= 1.20; // +20%
}

$subtotal = ($consumo * $precio) + $mantenimiento + $alumbrado + $municipalidad;
$igv = round($subtotal * 0.18, 2);
$total = round($subtotal + $igv, 2);

// descuento pronto pago (10% si la fecha actual <= fecha_limite)
$hoy = date("Y-m-d");
$descuento = 0;
if (!empty($fecha_limite) && $hoy <= $fecha_limite) {
    $descuento = round($total * 0.10, 2);
}
$total_final = round($total - $descuento, 2);

// Muestra el desglose y proporciona botón para guardar
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Resultado Factura</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
  <h3>Desglose de la Factura</h3>
  <table class="table table-bordered">
    <tr><th>Consumo</th><td><?= htmlspecialchars($consumo) ?></td></tr>
    <tr><th>Precio unidad (original)</th><td><?= number_format($precio_original,2) ?></td></tr>
    <tr><th>Precio unidad (aplicado)</th><td><?= number_format($precio,2) ?></td></tr>
    <tr><th>Cargos fijos</th><td>Mantenimiento: <?= number_format($mantenimiento,2) ?>, Alumbrado: <?= number_format($alumbrado,2) ?>, Municipalidad: <?= number_format($municipalidad,2) ?></td></tr>
    <tr><th>Subtotal</th><td><?= number_format($subtotal,2) ?></td></tr>
    <tr><th>IGV 18%</th><td><?= number_format($igv,2) ?></td></tr>
    <tr><th>Total</th><td><?= number_format($total,2) ?></td></tr>
    <tr><th>Descuento pronto pago</th><td><?= number_format($descuento,2) ?></td></tr>
    <tr><th>Total final</th><td><strong><?= number_format($total_final,2) ?></strong></td></tr>
  </table>

  <!-- Form para guardar en BD (oculto inputs con los valores calculados) -->
  <form action="guardar.php" method="POST">
    <input type="hidden" name="consumo" value="<?= htmlspecialchars($consumo) ?>">
    <input type="hidden" name="precio_unitario" value="<?= htmlspecialchars($precio_original) ?>">
    <input type="hidden" name="precio_aplicado" value="<?= htmlspecialchars($precio) ?>">
    <input type="hidden" name="mantenimiento" value="<?= htmlspecialchars($mantenimiento) ?>">
    <input type="hidden" name="alumbrado" value="<?= htmlspecialchars($alumbrado) ?>">
    <input type="hidden" name="municipalidad" value="<?= htmlspecialchars($municipalidad) ?>">
    <input type="hidden" name="subtotal" value="<?= htmlspecialchars($subtotal) ?>">
    <input type="hidden" name="igv" value="<?= htmlspecialchars($igv) ?>">
    <input type="hidden" name="total" value="<?= htmlspecialchars($total) ?>">
    <input type="hidden" name="descuento" value="<?= htmlspecialchars($descuento) ?>">
    <input type="hidden" name="total_final" value="<?= htmlspecialchars($total_final) ?>">
    <input type="hidden" name="fecha_emision" value="<?= htmlspecialchars($fecha_emision) ?>">
    <input type="hidden" name="fecha_limite" value="<?= htmlspecialchars($fecha_limite) ?>">

    <button type="submit" class="btn btn-success">Guardar Factura</button>
    <a href="nueva_factura.php" class="btn btn-secondary">Volver</a>
  </form>
</div>
</body>
</html>
