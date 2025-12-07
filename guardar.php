<?php
require "conexion.php";

// =============================
// VALIDAR CAMPOS
// =============================
if (
    empty($_POST['cliente']) ||
    empty($_POST['consumo']) ||
    empty($_POST['precio']) ||
    empty($_POST['cargo_fijo'])
) {
    echo "<script>alert('Todos los campos son obligatorios');history.back();</script>";
    exit;
}

// =============================
// RECIBIR DATOS DEL FORMULARIO
// =============================
$cliente     = $_POST['cliente'];
$consumo     = floatval($_POST['consumo']);
$precio      = floatval($_POST['precio']);
$cargo_fijo  = floatval($_POST['cargo_fijo']);

$limite       = 100;     // Límite para tarifa especial
$tarifa_extra = 0.20;    // +20% si pasa consumo
$descuento    = 0;       // puedes activarlo luego si quieres

// =============================
// CÁLCULOS
// =============================

// Subtotal base
$subtotal = $consumo * $precio;

// Tarifa especial por consumo alto
if ($consumo > $limite) {
    $subtotal += $subtotal * $tarifa_extra;
}

// Cargos fijos
$subtotal += $cargo_fijo;

// IGV 18%
$igv = $subtotal * 0.18;

// Total final
$total_final = $subtotal + $igv;

// =============================
// GUARDAR EN BASE DE DATOS
// =============================
$sql = "INSERT INTO facturas (cliente, consumo, precio, cargo_fijo, subtotal, igv, total_final, fecha)
        VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";

$stmt = $conexion->prepare($sql);

$ok = $stmt->execute([
    $cliente,
    $consumo,
    $precio,
    $cargo_fijo,
    $subtotal,
    $igv,
    $total_final
]);

// =============================
// RESPUESTA
// =============================
if ($ok) {
    $id = $conexion->lastInsertId();
    echo "<script>
        alert('Factura guardada correctamente');
        window.location='factura_pdf.php?id=$id';
    </script>";
} else {
    echo "<script>alert('Error al guardar factura');history.back();</script>";
}
