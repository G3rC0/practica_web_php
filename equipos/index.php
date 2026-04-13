<?php include("../includes/header.php"); ?>
<?php include("../config/db.php"); ?>

<h3 class="mb-3">lista de equipos</h3>

<a href="crear.php" class="btn btn-primary mb-3">equipo nuevo</a>

<table class="table">
    <thead>
        <tr>
            <th>id</th>
            <th>serie</th>
            <th>equipo</th>
            <th>tipo</th>
            <th>fecha</th>
            <th>estado</th>
            <th></th>
        </tr>
    </thead>
    <tbody>

<?php
$res = $conexion->query("SELECT * FROM equipos_laboratorio");

if($res && $res->num_rows > 0){
    while($e = $res->fetch_assoc()){
?>

<tr>
    <td><?= $e['id'] ?></td>
    <td><?= $e['numero_serie'] ?></td>
    <td><?= $e['nombre_equipo'] ?></td>
    <td><?= $e['tipo'] ?></td>
    <td><?= $e['fecha_adquisicion'] ?></td>
    <td>
        <?php
        if($e['estado_operativo'] == 1){
            echo "Activo";
        } else {
            echo "En reparación";
        }
        ?>
    </td>
    <td>
        <a href="editar.php?id=<?= $e['id'] ?>" class="btn btn-sm btn-outline-secondary">editar</a>
        <a href="eliminar.php?id=<?= $e['id'] ?>" class="btn btn-sm btn-outline-danger">eliminar</a>
    </td>
</tr>

<?php
    }
} else {
    echo "<tr><td colspan='7'>Sin registros por ahora</td></tr>";
}
?>

    </tbody>
</table>

<?php include("../includes/footer.php"); ?>