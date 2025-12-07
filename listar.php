<?php
require "conexion.php";
$facturas = $conexion->query("SELECT * FROM facturas ORDER BY id DESC");
?>

<h2>Facturas Registradas</h2>

<table border="1" cellpadding="5">
<tr>
    <th>ID</th><th>Subtotal</th><th>IGV</th><th>Total Final</th><th>Fecha</th><th>PDF</th>
</tr>

<?php foreach($facturas as $f) { ?>
<tr>
    <td><?= $f['id'] ?></td>
    <td><?= $f['subtotal'] ?></td>
    <td><?= $f['igv'] ?></td>
    <td><?= $f['total_final'] ?></td>
    <td><?= $f['fecha_emision'] ?></td>
    <td><a href="factura_pdf.php?id=<?= $f['id'] ?>">PDF</a></td>
</tr>
<?php } ?>
</table>

<a href="index.php">Nueva Factura</a>
