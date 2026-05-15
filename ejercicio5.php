<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
<title>Ejercicio 5</title>
</head>
<body>
<h1>Ejercicio 5: Calcular el área de un triángulo</h1>
<form method="post">
Base del triángulo: <input type="number" step="0.01" name="base" required>
<br><br>
  Altura del triángulo: <input type="number" step="0.01" name="altura" required>
<br><br>
<button type="submit">Calcular Área</button>
</form>

<?php
if ($_POST) {
$base = $_POST['base'];
  $altura = $_POST['altura'];
$area = ($base * $altura) / 2;
 echo "<h3>Resultado:</h3>";
echo "El área del triángulo con base $base y altura $altura es: $area";
}
?>
</body>
</html>
