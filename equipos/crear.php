<?php include("../includes/header.php"); ?>
<?php include("../config/db.php"); ?>

<h2>equipo nuevo</h2>

<form method="POST">

    <input type="text" name="numero_serie" placeholder="Serie" class="form-control mb-2" required>

    <input type="text" name="nombre_equipo" placeholder="Nombre" class="form-control mb-2" required>

    <select name="tipo" class="form-control mb-2">
        <option>computadora</option>
        <option>proyector</option>
        <option>servidor</option>
        <option>redes</option>
    </select>

    <input type="date" name="fecha_adquisicion" class="form-control mb-2">

    <select name="estado_operativo" class="form-control mb-2">
        <option value="1">activo</option>
        <option value="0">en reparación</option>
    </select>

    <button type="submit" name="guardar" class="btn btn-success">guardar</button>

</form>
<?php
if(isset($_POST['guardar'])){

    $serie = $_POST['numero_serie'];
    $nombre = $_POST['nombre_equipo'];
    $tipo = $_POST['tipo'];
    $fecha = $_POST['fecha_adquisicion'];
    $estado = $_POST['estado_operativo'];

    $sql = "INSERT INTO equipos_laboratorio 
    (numero_serie, nombre_equipo, tipo, fecha_adquisicion, estado_operativo)
    VALUES ('$serie','$nombre','$tipo','$fecha','$estado')";

    $conexion->query($sql);

    header("Location: index.php");
}
?>