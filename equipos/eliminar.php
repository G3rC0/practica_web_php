<?php
include("../config/db.php");

$id = $_GET['id'];

$conexion->query("DELETE FROM equipos_laboratorio WHERE id=$id");

header("Location: index.php");
?>