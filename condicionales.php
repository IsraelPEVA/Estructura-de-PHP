<?php
// condicionales.php - ejemplos de if, else, elseif y switch
include 'includes/header.php';
include 'includes/menu.php';
?>
<main class="content">
<h2>Condicionales</h2>


<?php
// Ejemplo 1: if / else
$nota = 8;
echo '<h3>Ejemplo if / else</h3>';
if ($nota >= 7) {
echo '<p>La nota es ' . $nota . ': <strong>Aprobado</strong></p>';
} else {
echo '<p>La nota es ' . $nota . ': <strong>Reprobado</strong></p>';
}


// Ejemplo 2: if / elseif / else
$hora = (int)date('H'); // hora en formato 24h
echo '<h3>Ejemplo if / elseif / else</h3>';
if ($hora < 12) {
echo '<p>Buenos días — son las ' . date('H:i') . '</p>';
} elseif ($hora < 18) {
echo '<p>Buenas tardes — son las ' . date('H:i') . '</p>';
} else {
echo '<p>Buenas noches — son las ' . date('H:i') . '</p>';
}


// Ejemplo 3: switch
$diaSemana = date('N'); // 1 (Lunes) a 7 (Domingo)
echo '<h3>Ejemplo switch</h3>';
switch ($diaSemana) {
case 6:
case 7:
echo '<p>Hoy es fin de semana.</p>';
break;
default:
echo '<p>Hoy es día laboral.</p>';
}
?>


</main>
<?php include 'includes/footer.php'; ?>