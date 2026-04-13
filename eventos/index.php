<?php include("../includes/header.php"); ?>
<?php include("../config/db.php"); ?>

<h3 class="mb-3">eventos registrados</h3>

<a href="crear.php" class="btn btn-primary mb-3">+ evento nuevo</a>

<table class="table">
    <thead>
        <tr>
            <th>id</th>
            <th>titulo</th>
            <th>fecha</th>
            <th>modalidad</th>
            <th>cupo</th>
            <th></th>
        </tr>
    </thead>
    <tbody>

<?php
$res = $conexion->query("SELECT * FROM eventos_academicos");

if($res && $res->num_rows > 0){
    while($ev = $res->fetch_assoc()){
?>

<tr>
    <td><?= $ev['id'] ?></td>
    <td><?= $ev['titulo_evento'] ?></td>
    <td><?= $ev['fecha_evento'] ?></td>
    <td><?= $ev['modalidad'] ?></td>
    <td><?= $ev['cupo_maximo'] ?></td>
    <td>
        <a href="editar.php?id=<?= $ev['id'] ?>" class="btn btn-sm btn-outline-secondary">Editar</a>
        <a href="eliminar.php?id=<?= $ev['id'] ?>" class="btn btn-sm btn-outline-danger">Eliminar</a>
    </td>
</tr>

<?php
    }
} else {
    echo "<tr><td colspan='6'>No hay eventos registrados</td></tr>";
}
?>

    </tbody>
</table>

<?php include("../includes/footer.php"); ?>