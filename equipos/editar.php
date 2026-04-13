<?php include("../includes/header.php"); ?>
<?php include("../config/db.php"); ?>

<?php
$id = $_GET['id'];

$resultado = $conexion->query("SELECT * FROM equipos_laboratorio WHERE id=$id");
$equipo = $resultado->fetch_assoc();
?>

<h2>editar equipo</h2>

<form method="POST">

<input type="text" name="numero_serie" value="<?= $equipo['numero_serie'] ?>" class="form-control mb-2">

<input type="text" name="nombre_equipo" value="<?= $equipo['nombre_equipo'] ?>" class="form-control mb-2">

<select name="tipo" class="form-control mb-2">
    <option <?= $equipo['tipo']=='Computadora'?'selected':'' ?>>computadora</option>
    <option <?= $equipo['tipo']=='Proyector'?'selected':'' ?>>proyector</option>
    <option <?= $equipo['tipo']=='Servidor'?'selected':'' ?>>servidor</option>
    <option <?= $equipo['tipo']=='Redes'?'selected':'' ?>>redes</option>
</select>

<input type="date" name="fecha_adquisicion" value="<?= $equipo['fecha_adquisicion'] ?>" class="form-control mb-2">

<select name="estado_operativo" class="form-control mb-2">
    <option value="1" <?= $equipo['estado_operativo']==1?'selected':'' ?>>Activo</option>
    <option value="0" <?= $equipo['estado_operativo']==0?'selected':'' ?>>Reparación</option>
</select>

<button type="submit" name="actualizar" class="btn btn-success">actualizar</button>

</form>

<?php
if(isset($_POST['actualizar'])){
    $serie = $_POST['numero_serie'];
    $nombre = $_POST['nombre_equipo'];
    $tipo = $_POST['tipo'];
    $fecha = $_POST['fecha_adquisicion'];
    $estado = $_POST['estado_operativo'];

    $conexion->query("UPDATE equipos_laboratorio 
    SET numero_serie='$serie',
        nombre_equipo='$nombre',
        tipo='$tipo',
        fecha_adquisicion='$fecha',
        estado_operativo='$estado'
    WHERE id=$id");

    header("Location: index.php");
}
?>

<?php include("../includes/footer.php"); ?>