<?php
session_start();
include("../config/conexion.php");

$email = $_POST['email'];
$pass = $_POST['contrasena'];

$sql = "SELECT * FROM usuarios WHERE email='$email' AND contrasena='$pass'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    $_SESSION['id'] = $user['id'];
    $_SESSION['rol'] = $user['rol'];
    $_SESSION['nombre'] = $user['nombre'];

    if ($user['rol'] == 1) {
        header("Location: ../docente/panel.php");
    } else {
        header("Location: ../estudiante/panel.php");
    }
} else {
    echo "Datos incorrectos";
}
?>