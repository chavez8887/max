<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Nueva Factura</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<script>
function validar() {
    let consumo = document.getElementById("consumo").value;
    let precio = document.getElementById("precio").value;

    if (consumo <= 0 || precio <= 0) {
        alert("Los valores deben ser mayores a 0");
        return false;
    }
    return true;
}
</script>
</head>

<body class="bg-light">

<div class="container mt-4">
<h3>Nueva Factura</h3>
<hr>

<form action="procesar.php" method="POST" onsubmit="return validar()" class="row g-3">

<div class="col-md-6">
    <label>Consumo (kWh/m³)</label>
    <input type="number" id="consumo" name="consumo" class="form-control" step="0.01" required>
</div>

<div class="col-md-6">
    <label>Precio por Unidad</label>
    <input type="number" id="precio" name="precio" class="form-control" step="0.01" required>
</div>

<div class="col-md-4">
    <label>Cargo Mantenimiento</label>
    <input type="number" name="mantenimiento" class="form-control" step="0.01" required>
</div>

<div class="col-md-4">
    <label>Alumbrado Público</label>
    <input type="number" name="alumbrado" class="form-control" step="0.01" required>
</div>

<div class="col-md-4">
    <label>Municipalidad</label>
    <input type="number" name="municipalidad" class="form-control" step="0.01" required>
</div>

<div class="col-md-6">
    <label>Fecha Emisión</label>
    <input type="date" name="fecha_emision" class="form-control" required>
</div>

<div class="col-md-6">
    <label>Fecha Límite de Pago</label>
    <input type="date" name="fecha_limite" class="form-control" required>
</div>

<div class="col-12">
    <button class="btn btn-primary w-100">Generar Factura</button>
</div>

</form>

</div>
</body>
</html>
