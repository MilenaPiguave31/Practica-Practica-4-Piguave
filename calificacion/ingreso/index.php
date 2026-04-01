<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">

</head>
<body>
    <h2>Inicio de Sesión</h2>
    <form action="auth/validar.php" method="POST">
        Email: <input type="email" name="email" required><br>
        Contraseña: <input type="password" name="contrasena" required><br>
        <button type="submit">Ingresar</button>
    </form>
</body>
</html>