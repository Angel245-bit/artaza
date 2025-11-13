<?php
session_start();
require 'conexion.php';

// Verificar que esté logueado
if(!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$usuario = $_SESSION['usuario'];

// Buscar si el usuario ya tiene un CV
$stmt = $conn->prepare("SELECT * FROM cvs WHERE usuario_id=?");
$stmt->bind_param("i", $usuario['id']);
$stmt->execute();
$result = $stmt->get_result();
$cv = $result->fetch_assoc();

// Procesar envío del formulario
if(isset($_POST['guardar'])) {
    $titulo = $_POST['titulo'];
    $educacion = $_POST['educacion'];
    $experiencia = $_POST['experiencia'];
    $habilidades = $_POST['habilidades'];
    $nivel = $_POST['nivel'];
    $elo_fide = $_POST['elo_fide'];

    // Subida de imagen
    $foto = $cv['foto'] ?? '';
    if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $carpeta = 'uploads/';
        if(!is_dir($carpeta)) mkdir($carpeta, 0755, true);
        $nombreArchivo = time().'_'.basename($_FILES['foto']['name']);
        move_uploaded_file($_FILES['foto']['tmp_name'], $carpeta.$nombreArchivo);
        $foto = $carpeta.$nombreArchivo;
    }

    if($cv) {
        // Actualizar CV existente
        $stmt = $conn->prepare("UPDATE cvs SET titulo=?, educacion=?, experiencia=?, habilidades=?, foto=?, nivel=?, elo_fide=? WHERE id=?");
        $stmt->bind_param("ssssssii", $titulo, $educacion, $experiencia, $habilidades, $foto, $nivel, $elo_fide, $cv['id']);
    } else {
        // Crear nuevo CV
        $stmt = $conn->prepare("INSERT INTO cvs (usuario_id, titulo, educacion, experiencia, habilidades, foto, nivel, elo_fide) VALUES (?,?,?,?,?,?,?,?)");
        $stmt->bind_param("issssssi", $usuario['id'], $titulo, $educacion, $experiencia, $habilidades, $foto, $nivel, $elo_fide);
    }

    if($stmt->execute()) {
        header("Location: ver_cvs.php");
        exit();
    } else {
        echo "Error al guardar CV: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi CV - Historic Chess</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        body { font-family: Arial, sans-serif; background: #111; color: #fff; text-align: center; }
        .container { margin: 50px auto; padding: 20px; max-width: 600px; background: rgba(30,30,30,0.9); border-radius: 10px; }
        input, textarea { width: 100%; margin: 5px 0; padding: 8px; border-radius: 5px; border: none; }
        input[type="file"] { background: #333; color: #fff; }
        button { padding: 10px 20px; background: #facc15; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        button:hover { background: #eab308; }
        img { max-width: 150px; margin-bottom: 10px; border-radius: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h1><?php echo $cv ? "Editar mi CV" : "Crear mi CV"; ?></h1>

        <?php if($cv && $cv['foto']): ?>
            <img src="<?php echo $cv['foto']; ?>" alt="Foto de CV">
        <?php endif; ?>

        <form action="" method="post" enctype="multipart/form-data">
            <input type="text" name="titulo" placeholder="Título profesional" value="<?php echo htmlspecialchars($cv['titulo'] ?? ''); ?>" required>
            <textarea name="educacion" placeholder="Educación"><?php echo htmlspecialchars($cv['educacion'] ?? ''); ?></textarea>
            <textarea name="experiencia" placeholder="Experiencia"><?php echo htmlspecialchars($cv['experiencia'] ?? ''); ?></textarea>
            <textarea name="habilidades" placeholder="Habilidades"><?php echo htmlspecialchars($cv['habilidades'] ?? ''); ?></textarea>
            <input type="text" name="nivel" placeholder="Nivel (Ej: Maestro Internacional)" value="<?php echo htmlspecialchars($cv['nivel'] ?? ''); ?>">
            <input type="number" name="elo_fide" placeholder="Elo FIDE" value="<?php echo htmlspecialchars($cv['elo_fide'] ?? ''); ?>">
            <input type="file" name="foto" accept="image/*">
            <button type="submit" name="guardar"><?php echo $cv ? "Actualizar CV" : "Guardar CV"; ?></button>
        </form>
        <br>
        <a href="principal.php">⬅️ Volver al inicio</a>
    </div>
</body>
</html>
