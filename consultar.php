<?php

include("conexion.php");

$sql = "SELECT * FROM clubes_escolares";

$resultado = mysqli_query($conexion,$sql);

$datos = [];

while($fila = mysqli_fetch_assoc($resultado))
{
    $datos[] = $fila;
}

echo json_encode($datos);

?>