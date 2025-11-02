<?php
// arreglos.php - ejemplos de arreglos indexados, asociativos y multidimensionales
include 'includes/header.php';
include 'includes/menu.php';
?>
<main class="content">
<h2>Arreglos</h2>


<?php
// Arreglo indexado
$colores = ['Rojo', 'Verde', 'Azul'];
echo '<h3>Arreglo indexado</h3>';
echo '<p>Usando print_r para mostrar estructura:</p>';
echo '<pre>';
print_r($colores);
echo '</pre>';


// Arreglo asociativo
$persona = [
'nombre' => 'María',
'edad' => 23,
'ciudad' => 'Ciudad de México'
];
echo '<h3>Arreglo asociativo</h3>';
echo '<ul>';
foreach ($persona as $clave => $valor) {
echo '<li>' . ucfirst($clave) . ': ' . $valor . '</li>';
}
echo '</ul>';


// Arreglo multidimensional
$matriz = [
['producto' => 'Camisa', 'precio' => 250],
['producto' => 'Pantalón', 'precio' => 420],
['producto' => 'Calcetines', 'precio' => 80]
];
echo '<h3>Arreglo multidimensional</h3>';
echo '<table class="tabla">';
echo '<thead><tr><th>Producto</th><th>Precio</th><th>Impuesto (10%)</th></tr></thead>';
echo '<tbody>';
foreach ($matriz as $fila) {
// uso de condicional para mostrar si el precio supera cierto umbral
$impuesto = $fila['precio'] * 0.10;
echo '<tr>';
echo '<td>' . $fila['producto'] . '</td>';
echo '<td>$' . number_format($fila['precio'], 2) . '</td>';
echo '<td>$' . number_format($impuesto, 2) . '</td>';
echo '</tr>';
}
echo '</tbody>';
echo '</table>';
?>


</main>
<?php include 'includes/footer.php'; ?>