<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
  <title>Ejercicio 4</title>
</head>
<body>
<h1>Ejercicio 4: Convertir grados Celsius a Fahrenheit</h1>
<form method="post">
Grados Celsius: <input type="number" step="0.01" name="celsius" required>
  <br><br>
<button type="submit">Convertir</button>
</form>

<?php
if ($_POST) {
  $celsius = $_POST['celsius'];
$fahrenheit = ($celsius * 9 / 5) + 32;
echo "<h3>Resultado:</h3>";
 echo "$celsius °C equivalen a $fahrenheit °F.";
}
?>
</body>
</html>
