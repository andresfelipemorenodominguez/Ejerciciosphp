<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Ejercicio 1</title>
</head>
<body>
<h1>Ejercicio 1: Sumar dos números</h1>
<form method="post">
Número 1: <input type="number" name="n1" required>
<br><br>
  Número 2: <input type="number" name="n2" required>
<br><br>
<button type="submit">Sumar</button>
</form>

<?php
if ($_POST) {
$num1 = $_POST['n1'];
  $num2 = $_POST['n2'];
$suma = $num1 + $num2;
    echo "<h3>La suma de $num1 y $num2 es: $suma</h3>";
}
?>
</body>
</html>
