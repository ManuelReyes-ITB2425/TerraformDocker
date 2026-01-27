<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Extagram Sprint 2</title>
    <link rel="stylesheet" href="/css/style.css?v=3">
</head>
<body>

    <nav>
        <h1>EXTAGRAM</h1>
    </nav>

    <div class="container">
        <form method="POST" enctype="multipart/form-data" action="upload.php" class="card">
            <input type="text" name="post" placeholder="Escribe algo..." required>
            <input id="file" type="file" name="photo" style="display:none;" onchange="mostrarPrevisualizacion(event)">
            <label for="file" class="upload-label-container">
                <div class="upload-placeholder">
                    <span class="upload-icon">📷</span>
                    <span class="upload-text">Seleccionar imagen</span>
                </div>
                <img id="preview">
            </label>
            <input type="submit" value="Publicar">
        </form>

        <?php
        // Conexión al servicio s7-db
        $db = new mysqli("s7-db", "extagram_admin", "pass123", "extagram_db");

        if ($db->connect_error) {
            echo "<div class='card' style='color:red; padding:20px;'>Error conectando a S7: " . $db->connect_error . "</div>";
        } else {
            $resultado = $db->query("SELECT * FROM posts ORDER BY photourl DESC");
            if ($resultado) {
                foreach ($resultado as $fila) {
                    echo "<div class='card post'>";
                    if (!empty($fila['photourl'])) {
                        // Las imágenes las sirve S5
                        echo "<img src='uploads/" . $fila['photourl'] . "'>";
                    }
                    if (!empty($fila['post'])) {
                        echo "<div class='post-content'><p class='post-text'>" . $fila['post'] . "</p></div>";
                    }
                    echo "</div>";
                }
            }
        }
        ?>
    </div>

    <div style="text-align: center; margin: 30px 0; color: #888; font-family: monospace;">
        Sprint 2 - Procesado por: <b style="color: #2563eb;"><?php echo gethostname(); ?></b>
    </div>

    <script>
        function mostrarPrevisualizacion(event) {
            var output = document.getElementById('preview');
            if(event.target.files.length > 0) {
                output.src = URL.createObjectURL(event.target.files[0]);
                output.classList.add('has-image');
                output.onload = function() { URL.revokeObjectURL(output.src) }
            }
        }
    </script>
</body>
</html>
