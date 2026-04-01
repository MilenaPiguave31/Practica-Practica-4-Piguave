<?php
session_start();
include("../config/conexion.php");

$usuario_id = $_POST['usuario_id'];
$asignatura_id = $_POST['asignatura_id'];
$parcial = $_POST['parcial'];
$teoria = $_POST['teoria'];
$practica = $_POST['practica'];

$sql = "INSERT INTO notas 
(asignatura_id, usuario_id, parcial, teoria, practica, usuario_id_creacion, fecha_creacion, hora_creacion)
VALUES 
('$asignatura_id','$usuario_id','$parcial','$teoria','$practica','".$_SESSION['id']."',NOW(),CURTIME())";

if ($conn->query($sql)) {
    echo "Nota guardada";
} else {
    echo "Error";
}
?>