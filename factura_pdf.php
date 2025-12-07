<?php
require "conexion.php";
require "libs/dompdf/autoload.inc.php";

use Dompdf\Dompdf;

$id = $_GET['id'];
$f = $conexion->query("SELECT * FROM facturas WHERE id=$id")->fetch(PDO::FETCH_ASSOC);

$html = '
<style>
    body {
        font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
        margin: 20px;
        font-size: 14px;
    }
    h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #2c3e50;
    }
    .factura-box {
        width: 100%;
        border: 1px solid #999;
        padding: 15px;
        border-radius: 8px;
        background: #f9f9f9;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }
    table th {
        background: #34495e;
        color: #fff;
        padding: 10px;
        text-align: left;
    }
    table td {
        padding: 10px;
        border-bottom: 1px solid #ccc;
    }
    .total {
        font-weight: bold;
        background: #ecf0f1;
    }
</style>

<h2>Factura de Servicio</h2>

<div class="factura-box">
    <table>
        <tr>
            <th>Descripción</th>
            <th>Valor</th>
        </tr>
        <tr>
            <td>Consumo</td>
            <td>'.$f["consumo"].'</td>
        </tr>
        <tr>
            <td>Subtotal</td>
            <td>S/ '.$f["subtotal"].'</td>
        </tr>
        <tr>
            <td>IGV</td>
            <td>S/ '.$f["igv"].'</td>
        </tr>
        <tr class="total">
            <td>Total Final</td>
            <td>S/ '.$f["total_final"].'</td>
        </tr>
    </table>
</div>
';

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->render();
$dompdf->stream("factura_$id.pdf", ["Attachment" => false]);
