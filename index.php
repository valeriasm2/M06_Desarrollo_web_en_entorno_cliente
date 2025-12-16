<?php
// Si se recibe una petición AJAX para explorar carpeta
if (isset($_GET['ajax']) && $_GET['ajax'] === 'explorar' && isset($_GET['carpeta'])) {
    $nombreCarpeta = basename($_GET['carpeta']); // Seguridad básica
    $ruta = __DIR__ . '/' . $nombreCarpeta;

    if (!is_dir($ruta)) {
        http_response_code(404);
        exit('No es una carpeta válida');
    }

    $archivos = array_diff(scandir($ruta), array('.', '..'));

    echo "<h3>Contenido de $nombreCarpeta</h3>";
    echo "<div class='button-container'>";

    foreach ($archivos as $archivo) {
        $rutaCompleta = $ruta . '/' . $archivo;
        $rutaArchivo = $nombreCarpeta . '/' . $archivo;
        
        if (is_dir($rutaCompleta)) {
            // Es una subcarpeta
            echo "<button class='button folder-button' onclick=\"cargarInteriorCarpeta('$rutaArchivo')\">📁 $archivo</button>\n";
        } else {
            // Es un archivo
            $extension = pathinfo($archivo, PATHINFO_EXTENSION);
            if ($extension === 'html') {
                echo "<button class='button' onclick=\"cargarArchivo('$rutaArchivo')\">📄 $archivo</button>\n";
            } else {
                // Otros archivos (CSS, JS, JSON, etc.) - solo mostrar
                echo "<button class='button' style='opacity:0.6' disabled>📎 $archivo</button>\n";
            }
        }
    }

    echo "</div>";

    // Botón para volver atrás
    echo "<div style='margin-top:20px;'>";
    echo "<button class='button' onclick=\"document.getElementById('contenido-programa').innerHTML=''\">← Volver</button>";
    echo "</div>";
    exit; // Terminar aquí para peticiones AJAX
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Módulo M06</title>
    <link rel="stylesheet" href="/styles.css?<?php echo time(); ?>">
    <script>
        // Utilidad para escapar HTML
        function escapeHtml(text) {
            var map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return text.replace(/[&<>"']/g, function(m) { return map[m]; });
        }

        function cargarInteriorCarpeta(carpeta) {
            const contenedor = document.getElementById('contenido-programa');
            contenedor.innerHTML = "<p style='text-align:center;'>Cargando contenido de la carpeta...</p>";

            fetch('?ajax=explorar&carpeta=' + encodeURIComponent(carpeta))
                .then(res => {
                    if (!res.ok) throw new Error('No se pudo cargar el contenido de la carpeta');
                    return res.text();
                })
                .then(html => {
                    contenedor.innerHTML = html;
                })
                .catch(err => {
                    contenedor.innerHTML = "<p style='color:red'>Error cargando el contenido de la carpeta.</p>";
                });
        }

        function cargarArchivo(ruta) {
            // Cargamos por AJAX el archivo y lo insertamos en #contenido-programa
            const contenedor = document.getElementById('contenido-programa');
            contenedor.innerHTML = "<p style='text-align:center;'>Cargando...</p>";
            
            fetch(ruta)
                .then(res => {
                    if (!res.ok) throw new Error('No se pudo cargar el archivo');
                    return res.text();
                })
                .then(html => {
                    contenedor.innerHTML = html;
                })
                .catch(err => {
                    contenedor.innerHTML = "<p style='color:red'>Error cargando el programa.</p>";
                });
        }
    </script>
</head>
<body>

    <header>
        <div class="card-presentacion">
            <h1>Entorno Cliente</h1>
            <p>Selecciona el proyecto que quieras abrir:</p>
        </div>
    </header>

    <main>
        <section class="quick-access">
            <div class="button-container">
                <?php
                // Listar archivos HTML de Programas_Basicos
                $carpetaBasicos = __DIR__ . "/Programas_Basicos";
                
                if (is_dir($carpetaBasicos)) {
                    $archivos = scandir($carpetaBasicos);
                    foreach ($archivos as $archivo) {
                        if (pathinfo($archivo, PATHINFO_EXTENSION) === 'html') {
                            $nombre = pathinfo($archivo, PATHINFO_FILENAME);
                            // Botón que carga por AJAX el archivo correspondiente
                            echo "<button class='button' type='button' onclick=\"cargarArchivo('Programas_Basicos/$archivo')\">$nombre</button>\n";
                        }
                    }
                }

                // Listar otras carpetas (excluyendo Programas_Basicos y .git)
                $items = scandir(__DIR__);

                foreach ($items as $item) {
                    $rutaCompleta = __DIR__ . '/' . $item;
                    if (
                        $item !== '.' && $item !== '..' &&
                        trim($item) !== 'Programas_Basicos' &&
                        trim($item) !== '.git' &&
                        is_dir($rutaCompleta)
                    ) {
                        // En vez de intentar cargar index de la carpeta, listamos sus archivos al hacer clic
                        echo "<button class='button folder-button' type='button' onclick=\"cargarInteriorCarpeta('$item')\">📁 $item</button>\n";
                    }
                }
                ?>
            </div>
            <div class="back-button-container">
                <a href="/index.php" class="button" aria-label="Acceso al Portafolio">Volver al Portafolio</a>
            </div>
        </section>
        <section id="contenido-programa" style="margin-top:32px;">
            <!-- Aquí se cargarán los programas seleccionados -->
        </section>
    </main>

    <?php include('../footer.php'); ?>

</body>
</html>