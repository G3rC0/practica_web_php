<?php include("../includes/header.php"); ?>
<?php include("../config/db.php"); ?>

<?php
$id = $_GET['id'];
$res = $conexion->query("SELECT * FROM eventos_academicos WHERE id=$id");
$evento = $res->fetch_assoc();
?>

<h2>editar evento</h2>

<form method="POST">

<input type="text" name="titulo_evento" value="<?= $evento['titulo_evento'] ?>" class="form-control mb-2">

<textarea name="descripcion" class="form-control mb-2"><?= $evento['descripcion'] ?></textarea>

<input type="datetime-local" name="fecha_evento" value="<?= date('Y-m-d\TH:i', strtotime($evento['fecha_evento'])) ?>" class="form-control mb-2">

<select name="modalidad" class="form-control mb-2">
    <option <?= $evento['modalidad']=='Presencial'?'selected':'' ?>>presencial</option>
    <option <?= $evento['modalidad']=='Virtual'?'selected':'' ?>>virtual</option>
    <option <?= $evento['modalidad']=='Híbrido'?'selected':'' ?>>hibrido</option>
</select>

<input type="number" name="cupo_maximo" value="<?= $evento['cupo_maximo'] ?>" class="form-control mb-2">

<button type="submit" name="actualizar" class="btn btn-success">Actualizar</button>

</form>

<?php
if(isset($_POST['actualizar'])){
    $conexion->query("UPDATE eventos_academicos SET
        titulo_evento='{$_POST['titulo_evento']}',
        descripcion='{$_POST['descripcion']}',
        fecha_evento='{$_POST['fecha_evento']}',
        modalidad='{$_POST['modalidad']}',
        cupo_maximo='{$_POST['cupo_maximo']}'
        WHERE id=$id");

    header("Location: index.php");
}
?>

<?php include("../includes/footer.php"); ?>