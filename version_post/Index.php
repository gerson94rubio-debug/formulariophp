<!DOCTYPE html>
<html>
<head>
    <title>Formulario POST</title>
</head>
<body>
    <h2>Formulario - Método POST</h2>
    <form action="paginadestino.php" method="POST">
        <label>Nombre completo:</label><br>
        <input type="text" name="nombre" required><br><br>

        <label>Número de documento:</label><br>
        <input type="text" name="documento" required><br><br>

        <label>Programa académico:</label><br>
        <select name="programa" required>
            <option value="">--Seleccione--</option>
            <option value="ADSO">ADSO</option>
            <option value="TPS">TPS</option>
        </select><br><br>

        <input type="submit" value="Enviar">
    </form>
</body>
</html>