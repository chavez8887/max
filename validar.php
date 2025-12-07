<?php
session_start();

// login simple SIN contraseña
if ($_POST['usuario'] !== "admin") {
    echo "<script>alert('Usuario incorrecto');location.href='index.php'</script>";
    exit;
}

header("Location: panel.php");
?>
