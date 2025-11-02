<?php
// menu.php - menú de navegación común
// Se pueden usar rutas absolutas o relativas según el hosting
$base = '/'; // Cambia si usas subcarpeta en tu hosting
?>
<nav class="main-nav">
<ul>
<li><a href="<?php echo $base; ?>index.php">Inicio</a></li>
<li><a href="<?php echo $base; ?>condicionales.php">Condicionales</a></li>
<li><a href="<?php echo $base; ?>bucles.php">Bucles</a></li>
<li><a href="<?php echo $base; ?>arreglos.php">Arreglos</a></li>
</ul>
</nav>