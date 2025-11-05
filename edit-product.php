<?php
session_start();
include("bd.php");
include("proteger.php");
include("permiso.php");

// Función simple para validar URL de imagen
function validarImagenUrl($url) {
    return filter_var($url, FILTER_VALIDATE_URL) && preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $url);
}

if (!isset($_GET['id'])) {
    die("Producto no especificado.");
}

$id = intval($_GET['id']);

// Traer info del producto
$stmt = $pdo->prepare("SELECT * FROM Producto WHERE id = ?");
$stmt->execute([$id]);
$producto = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$producto) die("Producto no encontrado.");

// Si se envió formulario de edición
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    $precio = trim($_POST['precio']);
    $imagen_url = trim($_POST['imagen_url']);
    
    // Validación básica
    $errores = [];
    if (empty($nombre)) $errores[] = "El nombre es obligatorio.";
    if (empty($descripcion)) $errores[] = "La descripción es obligatoria.";
    if (!is_numeric($precio) || $precio <= 0) $errores[] = "El precio debe ser un número positivo.";
    if (!validarImagenUrl($imagen_url)) $errores[] = "La URL de la imagen no es válida.";
    
    if (empty($errores)) {
        $sql = "UPDATE Producto SET nombre = ?, descripcion = ?, precio = ?, imagen = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        if ($stmt->execute([$nombre, $descripcion, $precio, $imagen_url, $id])) {
            $mensaje_exito = true;
        } else {
            $error = $stmt->errorInfo();
            $mensaje_error = "Error en la base de datos: " . htmlspecialchars($error[2]);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto - Chocolates Para Ti</title>
    <link rel="icon" type="image/png" sizes="32x32" href="https://www.chocolatesparati.net/wp-content/themes/masterbip/inc/favicon/favicon-32x32.png">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --chocolate-dark: #3d2817;
            --chocolate-medium: #6b4423;
            --gold: #d4af37;
            --cream: #f5e6d3;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            background: linear-gradient(135deg, #3d2817 0%, #5c4033 30%, #6b4423 60%, #8b6f47 100%);
            padding: 2rem;
            position: relative;
            overflow: auto;
        }

        /* Burbujas animadas de fondo */
        body::before, body::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            animation: float 15s infinite ease-in-out;
        }

        body::before {
            width: 100px;
            height: 100px;
            top: 10%;
            left: 20%;
            animation-delay: 0s;
        }

        body::after {
            width: 150px;
            height: 150px;
            bottom: 10%;
            right: 20%;
            animation-delay: 2s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); opacity: 0.3; }
            50% { transform: translateY(-30px) scale(1.1); opacity: 0.5; }
        }

        /* Contenedor principal */
        .form-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            padding: 3rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
            max-width: 600px;
            width: 100%;
            position: relative;
            z-index: 10;
            animation: slideIn 0.8s ease-out;
            max-height: 90vh;
            overflow-y: auto;
            margin: 2rem 0;
        }

        /* Personaliza la barra de scroll */
        .form-container::-webkit-scrollbar {
            width: 8px;
        }

        .form-container::-webkit-scrollbar-track {
            background: rgba(245, 230, 211, 0.3);
            border-radius: 10px;
        }

        .form-container::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #d4af37 0%, #f4a460 50%, #daa520 100%);
            border-radius: 10px;
        }

        .form-container::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #b89427 0%, #d49350 50%, #b8860b 100%);
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Header del formulario */
        .form-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .form-header h2 {
            font-size: 2.5rem;
            color: var(--chocolate-dark);
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, var(--chocolate-dark), var(--gold));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .form-header p {
            color: var(--chocolate-medium);
            font-size: 1rem;
        }

        /* Estilos del formulario */
        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            color: var(--chocolate-dark);
            font-weight: 600;
            margin-bottom: 0.5rem;
            font-size: 1rem;
        }

        input[type="text"],
        input[type="number"],
        input[type="url"],
        textarea {
            width: 100%;
            padding: 1rem;
            border: 2px solid var(--cream);
            border-radius: 15px;
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(245, 230, 211, 0.3);
            color: var(--chocolate-dark);
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: var(--gold);
            background: white;
            box-shadow: 0 0 15px rgba(212, 175, 55, 0.3);
            transform: translateY(-2px);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        /* Botón submit */
        .submit-btn {
            width: 100%;
            padding: 1.2rem;
            border: none;
            border-radius: 15px;
            background: linear-gradient(135deg, #d4af37 0%, #f4a460 50%, #daa520 100%);
            color: var(--chocolate-dark);
            font-size: 1.2rem;
            font-weight: bold;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(212, 175, 55, 0.4);
            margin-top: 1rem;
        }

        .submit-btn:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 15px 40px rgba(212, 175, 55, 0.6);
        }

        .submit-btn:active {
            transform: translateY(-2px) scale(0.98);
        }

        /* Botón volver */
        .back-btn {
            display: inline-block;
            margin-top: 1.5rem;
            padding: 0.8rem 2rem;
            background: rgba(61, 40, 23, 0.1);
            color: var(--chocolate-dark);
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-align: center;
        }

        .back-btn:hover {
            background: rgba(61, 40, 23, 0.2);
            transform: translateX(-5px);
        }

        /* Mensajes de éxito y error */
        .mensaje {
            padding: 1.5rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            animation: slideDown 0.5s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .mensaje-exito {
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            color: #155724;
            border: 2px solid #28a745;
        }

        .mensaje-error {
            background: linear-gradient(135deg, #f8d7da, #f5c6cb);
            color: #721c24;
            border: 2px solid #dc3545;
        }

        .mensaje-error ul {
            margin-left: 1.5rem;
            margin-top: 0.5rem;
        }

        .mensaje h3 {
            margin-bottom: 0.5rem;
            font-size: 1.2rem;
        }

        /* Preview de imagen */
        .image-preview {
            margin-top: 1rem;
            text-align: center;
        }

        .image-preview img {
            max-width: 100%;
            max-height: 200px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        }

        /* Responsive */
        @media (max-width: 600px) {
            .form-container {
                padding: 2rem 1.5rem;
            }

            .form-header h2 {
                font-size: 2rem;
            }

            .submit-btn {
                padding: 1rem;
                font-size: 1.1rem;
            }
        }
    </style>
</head>
<body>
    <div class="form-container">
        <div class="form-header">
            <h2>✏️ Editar Producto</h2>
            <p>Modifica la información del chocolate seleccionado</p>
        </div>

        <?php if (isset($mensaje_exito)): ?>
            <div class="mensaje mensaje-exito">
                <h3>✅ ¡Éxito!</h3>
                <p>Producto actualizado correctamente. Redirigiendo...</p>
            </div>
            <meta http-equiv="refresh" content="4;url=manage-products.php">
        <?php endif; ?>

        <?php if (!empty($errores)): ?>
            <div class="mensaje mensaje-error">
                <h3>❌ Errores encontrados:</h3>
                <ul>
                    <?php foreach ($errores as $err): ?>
                        <li><?= htmlspecialchars($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if (isset($mensaje_error)): ?>
            <div class="mensaje mensaje-error">
                <h3>❌ Error</h3>
                <p><?= $mensaje_error ?></p>
            </div>
        <?php endif; ?>

        <form action="edit-product.php?id=<?= $id ?>" method="POST" id="productoForm">
            <div class="form-group">
                <label for="nombre">Nombre del Producto</label>
                <input type="text" name="nombre" id="nombre" value="<?= htmlspecialchars($producto['nombre']) ?>" placeholder="Ej: Trufas Premium" required>
            </div>

            <div class="form-group">
                <label for="descripcion">Descripción</label>
                <textarea name="descripcion" id="descripcion" placeholder="Describe tu delicioso chocolate..." required><?= htmlspecialchars($producto['descripcion']) ?></textarea>
            </div>

            <div class="form-group">
                <label for="precio">Precio (Bs.)</label>
                <input type="number" step="0.01" name="precio" id="precio" value="<?= htmlspecialchars($producto['precio']) ?>" placeholder="45.00" required>
            </div>

            <div class="form-group">
                <label for="imagen_url">URL de la Imagen</label>
                <input type="url" name="imagen_url" id="imagen_url" value="<?= htmlspecialchars($producto['imagen']) ?>" placeholder="https://ejemplo.com/imagen.jpg" required>
                <div class="image-preview" id="imagePreview">
                    <?php if (!empty($producto['imagen'])): ?>
                        <img src="<?= htmlspecialchars($producto['imagen']) ?>" alt="Imagen actual del producto">
                    <?php endif; ?>
                </div>
            </div>

            <button type="submit" class="submit-btn">Actualizar Producto</button>
        </form>

        <a href="manage-products.php" class="back-btn">← Volver a la Gestión de Productos</a>
    </div>

    <script>
        // Preview de imagen en tiempo real
        const imagenInput = document.getElementById('imagen_url');
        const previewContainer = document.getElementById('imagePreview');

        imagenInput.addEventListener('input', function() {
            const url = this.value.trim();
            
            if (url && /\.(jpg|jpeg|png|gif|webp)$/i.test(url)) {
                previewContainer.innerHTML = `<img src="${url}" alt="Preview" onerror="this.src='https://via.placeholder.com/300x200?text=Imagen+no+disponible'">`;
            } else {
                previewContainer.innerHTML = '';
            }
        });
    </script>
</body>
</html>