<?php include("../includes/header.php"); ?>
<?php include("../config/db.php"); ?>

<h2>nuevo evento</h2>

<form method="POST">

<input type="text" name="titulo_evento" placeholder="Título" class="form-control mb-2" required>

<textarea name="descripcion" placeholder="Descripción" class="form-control mb-2"></textarea>

<input type="datetime-local" name="fecha_evento" class="form-control mb-2">

<select name="modalidad" class="form-control mb-2">
    <option>presencial</option>
    <option>virtual</option>
    <option>hibrido</option>
</select>

<input type="number" name="cupo_maximo" placeholder="Cupo" class="form-control mb-2">

<button type="submit" name="guardar" class="btn btn-success">guardar</button>

</form>

<?php
if(isset($_POST['guardar'])){
    $titulo = $_POST['titulo_evento'];
    $desc = $_POST['descripcion'];
    $fecha = $_POST['fecha_evento'];
    $modalidad = $_POST['modalidad'];
    $cupo = $_POST['cupo_maximo'];

    $conexion->query("INSERT INTO eventos_academicos 
    (titulo_evento, descripcion, fecha_evento, modalidad, cupo_maximo)
    VALUES ('$titulo','$desc','$fecha','$modalidad','$cupo')");

    header("Location: index.php");
}
?>

<?php include("../includes/footer.php"); ?>