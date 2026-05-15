<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
    <title>Ejercicio 2</title>
</head>
<body>
<h1>Ejercicio 2: Restar, multiplicar y dividir dos números</h1>
    <form method="post">
Número 1: <input type="number" name="n1" required>
<br><br>
    Número 2: <input type="number" name="n2" required>
<br><br>
<button type="submit">Calcular</button>
</form>

<?php
if ($_POST) {
$n1 = $_POST['n1'];
  $n2 = $_POST['n2'];
$resta = $n1 - $n2;
   $multiplicacion = $n1 * $n2;
echo "<h3>Resultados:</h3>";
    echo "La resta es: " . $resta . "<br>";
echo "La multiplicación es: " . $multiplicacion . "<br>";
if ($n2 != 0) {
  $division = $n1 / $n2;
 echo "La división es: " . $division . "<br>";
} else {
echo "La división no se puede realizar (no se puede dividir por cero).<br>";
}
}
?>
</body>
</html>
