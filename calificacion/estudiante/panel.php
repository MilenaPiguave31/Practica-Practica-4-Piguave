<?php
session_start();
include("../config/conexion.php");

if ($_SESSION['rol'] != 2) {
    header("Location: ../index.php");
}

$id = $_SESSION['id'];

$sql = "SELECT * FROM notas WHERE usuario_id='$id'";
$result = $conn->query($sql);
?>

<h2>Bienvenido Estudiante: <?php echo $_SESSION['nombre']; ?></h2>

<a href="../auth/logout.php">Cerrar sesión</a>

<h3>Mis Notas</h3>

<table border="1">
<tr>
    <th>Parcial</th>
    <th>Teoría</th>
    <th>Práctica</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
    <td><?php echo $row['parcial']; ?></td>
    <td><?php echo $row['teoria']; ?></td>
    <td><?php echo $row['practica']; ?></td>
</tr>
<?php } ?>

</table>