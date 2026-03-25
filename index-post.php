<?php
include("conexion.php");
$con = conexion();

$doc = $_POST["doc"];
$nom = $_POST["nom"];
$ape = $_POST["ape"];
$dir = $_POST["dir"];
$cel = $_POST["cel"];

$sql = "INSERT INTO persona(documento,nombre,apellido,direccion,celular)
        VALUES('$doc','$nom','$ape','$dir','$cel')";

pg_query($con, $sql);

header("Location:index.php");
?>