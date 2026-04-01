<?php
session_start();
if ($_SESSION['rol'] != 1) {
    header("Location: ../index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Panel de Tareas</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    
<h2>Bienvenido Docente: <?php echo $_SESSION['nombre']; ?></h2>

<a href="../auth/logout.php">Cerrar sesión</a>

<h3>Registrar Notas</h3>

<form action="notas.php" method="POST">
    ID Estudiante: <input type="number" name="usuario_id"><br>
    ID Asignatura: <input type="number" name="asignatura_id"><br>
    Parcial:
    <select name="parcial">
        <option value="1">1</option>
        <option value="2">2</option>
        <option value="3">Mejoramiento</option>
    </select><br>
    Teoría: <input type="number" step="0.01" name="teoria"><br>
    Práctica: <input type="number" step="0.01" name="practica"><br>

    <button type="submit">Guardar Nota</button>
</form>