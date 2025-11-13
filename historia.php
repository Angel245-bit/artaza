<?php
require_once 'conexion.php';

// Obtener todas las historias
$result = $conn->query("SELECT * FROM historia ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Historic.Chess - Historia del Ajedrez</title>
  <link rel="icon" href="favicon.ico" type="image/x-icon">
  <link rel="stylesheet" href="estilos.css">
</head>
<body>
  <img class="background-image" src="textura-color-verde-oscuro-grunge_469558-36318.jpg" alt="Fondo verde oscuro">

  <header>
      <div class="item"><a href="acerca.html">Historic.Chess</a></div>
      <div class="item" id="fecha-hora">Fecha y hora</div>
      <div class="item"><a href="usuario.php">Usuario</a></div>
      <button id="modo-btn" class="modo-btn">☀️ Modo claro</button>
      <div class="item">
          <a href="#" onclick="if(confirm('¿Seguro que querés cerrar sesión?')){ window.location.href='login.php'; }">Cerrar sesión</a>
      </div>
  </header>

  <div class="content">
    <h1>♟️ La Historia del Ajedrez</h1>

    <section class="historia">
      <?php while($fila = $result->fetch_assoc()): ?>
        <p><?php echo nl2br(htmlspecialchars($fila['contenido'])); ?></p>

        <?php if(!empty($fila['imagen']) && !empty($fila['enlace'])): ?>
          <article class="historia">
            <a href="<?php echo htmlspecialchars($fila['enlace']); ?>" target="_blank">
              <img src="<?php echo htmlspecialchars($fila['imagen']); ?>" alt="<?php echo htmlspecialchars($fila['titulo']); ?>">
              <h3><?php echo htmlspecialchars($fila['titulo']); ?></h3>
            </a>
          </article>
        <?php endif; ?>
      <?php endwhile; ?>
    </section>

    <a href="principal.php" class="btn-volver">⬅ Volver a la página principal</a>
  </div>

 <script>
        // Actualizar reloj
        function actualizarFechaHora() {
            const ahora = new Date();
            document.getElementById("fecha-hora").textContent = ahora.toLocaleString("es-AR", {
                dateStyle: "short",
                timeStyle: "medium"
            });
        }
        actualizarFechaHora();
        setInterval(actualizarFechaHora, 1000);

        // Mostrar/ocultar botón subir
        const btn = document.getElementById("btnSubir");
        window.addEventListener("scroll", () => {
            btn.style.display = (window.scrollY > 150) ? "block" : "none";
        });

        // Scroll suave hacia arriba
        btn.addEventListener("click", () => {
            window.scrollTo({ top: 0, behavior: "smooth" });
        });
    </script>
    <script>
  const modoBtn = document.getElementById("modo-btn");

  // Cambiar entre modos
  modoBtn.addEventListener("click", () => {
      document.body.classList.toggle("modo-claro");
      if (document.body.classList.contains("modo-claro")) {
          modoBtn.textContent = "🌙 Modo oscuro";
          localStorage.setItem("modo", "claro");
      } else {
          modoBtn.textContent = "☀️ Modo claro";
          localStorage.setItem("modo", "oscuro");
      }
  });

  // Cargar la preferencia guardada
  if (localStorage.getItem("modo") === "claro") {
      document.body.classList.add("modo-claro");
      modoBtn.textContent = "🌙 Modo oscuro";
  }
</script>
  <script src="script.js"></script>
</body>
</html>
