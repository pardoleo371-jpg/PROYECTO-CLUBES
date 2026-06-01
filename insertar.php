<?php

include("conexion.php");

$nombre = $_POST['nombre'];
$categoria = $_POST['categoria'];
$responsable = $_POST['responsable'];
$observaciones = $_POST['observaciones'];

$sql = "INSERT INTO clubes_escolares
(nombre,categoria,responsable,observaciones)
VALUES
('$nombre','$categoria','$responsable','$observaciones')";

mysqli_query($conexion,$sql);

header("Location: registro.html");

?>