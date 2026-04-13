<?php
include("../config/db.php");

$id = $_GET['id'];

$conexion->query("DELETE FROM eventos_academicos WHERE id=$id");

header("Location: index.php");
?>