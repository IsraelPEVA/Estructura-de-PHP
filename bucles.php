<?php
// bucles.php - ejemplos de for, while y foreach
include 'includes/header.php';
include 'includes/menu.php';
?>
<main class="content">
<h2>Bucles</h2>


<?php
// Array de ejemplo
$frutas = ['Manzana', 'Banana', 'Cereza', 'Durazno'];


// for
echo '<h3>Bucle for</h3>';
echo '<ul>';
for ($i = 0; $i < count($frutas); $i++) {
echo '<li>' . $frutas[$i] . '</li>'; // recorremos por índice
}
echo '</ul>';


// while
echo '<h3>Bucle while</h3>';
$i = 0;
echo '<ol>';
while ($i < count($frutas)) {
echo '<li>' . $frutas[$i] . '</li>';
$i++; // incremento importante para evitar bucle infinito
}
echo '</ol>';


// foreach
echo '<h3>Bucle foreach</h3>';
echo '<p>Recorrido con key => value</p>';
echo '<ul>';
foreach ($frutas as $key => $valor) {
echo '<li>Índice ' . $key . ': ' . $valor . '</li>';
}
echo '</ul>';
?>


</main>
<?php include 'includes/footer.php'; ?>