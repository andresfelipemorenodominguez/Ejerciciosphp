<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
    <title>Ejercicio 6</title>
</head>
<body>
<h1>Ejercicio 6: Verificar si un número es par o impar</h1>
<form method="post">
 Ingresa un número: <input type="number" name="numero" required>
<br><br>
<button type="submit">Verificar</button>
</form>

<?php
if ($_POST) {
$num = $_POST['numero'];
echo "<h3>Resultado:</h3>";
if ($num % 2 == 0) {
 echo "El número $num es <strong>PAR</strong>.";
} else {
echo "El número $num es <strong>IMPAR</strong>.";
}
}
?>
</body>
</html>
