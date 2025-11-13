<?php
session_start();
require 'conexion.php';

if(!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$usuario = $_SESSION['usuario'];

// Obtener todos los CVs
$result = $conn->query("
    SELECT cvs.*, usuarios.nombre AS nombre_usuario, usuarios.apellido AS apellido_usuario, usuarios.usuario AS username_usuario 
    FROM cvs 
    INNER JOIN usuarios ON cvs.usuario_id = usuarios.id 
    ORDER BY cvs.fecha DESC
");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>CVs de Usuarios - Historic Chess</title>
<link rel="stylesheet" href="estilos.css">
<style>
body { font-family: Arial, sans-serif; background: #111; color: #fff; text-align: center; }
.cv-card { background: rgba(30,30,30,0.9); margin: 20px auto; padding: 20px; border-radius: 10px; max-width: 600px; text-align: left; }
img { max-width: 150px; border-radius: 10px; margin-bottom: 10px; }
h2, h3 { margin: 5px 0; color: #facc15; }
p { margin: 5px 0; }
a { color: #facc15; text-decoration: none; }
.comentarios { margin-top: 15px; background: rgba(50,50,50,0.8); padding: 10px; border-radius: 8px; }
.comentario { border-bottom: 1px solid #666; padding: 5px 0; }
.comentario:last-child { border-bottom: none; }
textarea { width: 100%; padding: 8px; margin: 5px 0; border-radius: 5px; border: none; }
button { padding: 6px 12px; background: #facc15; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; margin-top: 5px; }
button:hover { background: #eab308; }
</style>
</head>
<body>
<h1>CVs de Usuarios</h1>
<a href="cv.php">➕ Crear/Editar mi CV</a> | <a href="principal.php">⬅️ Volver al inicio</a>
<hr>

<?php while($cv = $result->fetch_assoc()): ?>
<div class="cv-card">
    <?php if($cv['foto']): ?>
        <img src="<?php echo $cv['foto']; ?>" alt="Foto CV">
    <?php endif; ?>
    <h2><?php echo htmlspecialchars($cv['titulo']); ?></h2>
    <h3><?php echo htmlspecialchars($cv['nombre_usuario']." ".$cv['apellido_usuario']); ?> (<?php echo htmlspecialchars($cv['username_usuario']); ?>)</h3>
    <p><strong>Educación:</strong> <?php echo nl2br(htmlspecialchars($cv['educacion'])); ?></p>
    <p><strong>Experiencia:</strong> <?php echo nl2br(htmlspecialchars($cv['experiencia'])); ?></p>
    <p><strong>Habilidades:</strong> <?php echo nl2br(htmlspecialchars($cv['habilidades'])); ?></p>
    <p><strong>Nivel:</strong> <?php echo htmlspecialchars($cv['nivel']); ?></p>
    <p><strong>Elo FIDE:</strong> <?php echo htmlspecialchars($cv['elo_fide']); ?></p>

    <!-- Comentarios -->
    <div class="comentarios">
        <h4>Comentarios:</h4>
        <?php
        $stmtC = $conn->prepare("SELECT comentarios.*, usuarios.usuario AS username FROM comentarios INNER JOIN usuarios ON comentarios.usuario_id = usuarios.id WHERE cv_id=? ORDER BY fecha ASC");
        $stmtC->bind_param("i", $cv['id']);
        $stmtC->execute();
        $resC = $stmtC->get_result();
        while($com = $resC->fetch_assoc()):
        ?>
            <div class="comentario"><strong><?php echo htmlspecialchars($com['username']); ?>:</strong> <?php echo nl2br(htmlspecialchars($com['comentario'])); ?></div>
        <?php endwhile; ?>
        
        <!-- Formulario para agregar comentario -->
        <form action="guardar_comentario.php" method="post">
            <input type="hidden" name="cv_id" value="<?php echo $cv['id']; ?>">
            <textarea name="comentario" placeholder="Escribe tu comentario..." required></textarea>
            <button type="submit">Comentar</button>
        </form>
    </div>
</div>
<?php endwhile; ?>

</body>
</html>
