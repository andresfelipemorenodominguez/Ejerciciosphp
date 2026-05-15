<!DOCTYPE html>
<html lang="es">
  <head>
<meta charset="UTF-8">
<title>Ejercicio 3</title>
</head>
<body>
<h1>Ejercicio 3: Calcular el cuadrado y el cubo de un número</h1>
<form method="post">
 Ingresa un número: <input type="number" name="numero" required>
<br><br>
  <button type="submit">Calcular</button>
</form>

<?php
if ($_POST) {
 $num = $_POST['numero'];
$cuadrado = $num * $num; 
  $cubo = $num * $num * $num; 
echo "<h3>Resultados:</h3>";
 echo "El cuadrado de $num es: $cuadrado <br>";
echo "El cubo de $num es: $cubo <br>";
}
?>
</body>
</html>
