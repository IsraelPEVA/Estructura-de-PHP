<?php
// index.php - página principal
include 'includes/header.php';
include 'includes/menu.php';
?>
<main class="content">
  <h2>Bienvenido</h2>
  <?php
  // Mostrar saludo y fecha actual
  $usuario = 'Estudiante';
  echo "<p>Hola, <strong>$usuario</strong> — bienvenido al sitio de ejemplo.</p>";
  echo '<p>Fecha y hora actuales: <strong>' . date('d/m/Y H:i:s') . '</strong></p>';

  // Ejemplo del uso de count() con un arreglo sencillo
  $ejemplos = ['condicionales','bucles','arreglos'];
  echo '<p>Este sitio incluye ' . count($ejemplos) . ' secciones: ' . implode(', ', $ejemplos) . '.</p>';
  ?>

  <p>Usa el menú para navegar entre ejemplos de condicionales, bucles y arreglos.</p>

  <!-- Imagen principal del sitio -->
  <div style="text-align:center; margin-top:25px;">
    <img src="imagen.jpg" alt="Ejemplo de estructuras en PHP"
         style="width:60%; max-width:600px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.2);">
    <p style="margin-top:10px; font-style:italic; color:#555;">
      Ejemplo visual de estructuras y lógica en PHP
    </p>
  </div>
</main>
<?php include 'includes/footer.php'; ?>
