
<!DOCTYPE html>
<html>
<head>
    <title>Datos Recibidos - POST</title>
</head>
<body>
    <h2>Datos recibidos por POST</h2>

    <?php
    if (!empty($_POST['nombre']) && !empty($_POST['documento']) && !empty($_POST['programa'])) {
        echo "<table border='1'>
                <tr><th>Campo</th><th>Valor</th></tr>
                <tr><td>Nombre completo</td><td>{$_POST['nombre']}</td></tr>
                <tr><td>Número de documento</td><td>{$_POST['documento']}</td></tr>
                <tr><td>Programa académico</td><td>{$_POST['programa']}</td></tr>
              </table>";
    } else {
        echo "<p style='color:red;'>Todos los campos son obligatorios.</p>";
    }
    ?>
</body>
</html>
