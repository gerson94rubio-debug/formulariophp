<!DOCTYPE html>
<html>
<head>
    <title>Datos Recibidos - GET</title>
</head>
<body>
    <h2>Datos recibidos por GET</h2>

    <?php
    if (!empty($_GET['nombre']) && !empty($_GET['documento']) && !empty($_GET['programa'])) {
        echo "<table border='1'>
                <tr><th>Campo</th><th>Valor</th></tr>
                <tr><td>Nombre completo</td><td>{$_GET['nombre']}</td></tr>
                <tr><td>Número de documento</td><td>{$_GET['documento']}</td></tr>
                <tr><td>Programa académico</td><td>{$_GET['programa']}</td></tr>
              </table>";
    } else {
        echo "<p style='color:red;'>Todos los campos son obligatorios.</p>";
    }
    ?>
</body>
</html>
