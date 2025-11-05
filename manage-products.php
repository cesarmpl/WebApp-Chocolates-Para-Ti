<?php
session_start();
include("bd.php");
include("proteger.php");
include("permiso.php"); // Solo admin

$mensaje_eliminado = false;
$producto_eliminado_nombre = '';

// Si se recibe acción de eliminar
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    
    // Primero obtenemos el nombre del producto antes de eliminarlo
    $stmt_nombre = $pdo->prepare("SELECT nombre FROM Producto WHERE id = ?");
    $stmt_nombre->execute([$delete_id]);
    $producto = $stmt_nombre->fetch();
    $producto_eliminado_nombre = $producto['nombre'] ?? 'Producto';
    
    // Luego eliminamos
    $stmt = $pdo->prepare("DELETE FROM Producto WHERE id = ?");
    $stmt->execute([$delete_id]);
    $mensaje_eliminado = true;
}

// Traer todos los productos
$stmt = $pdo->query("SELECT * FROM Producto ORDER BY id DESC");
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestionar Productos</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" type="image/png" sizes="32x32" href="https://www.chocolatesparati.net/wp-content/themes/masterbip/inc/favicon/favicon-32x32.png">
    <script src="https://kit.fontawesome.com/b8acfdf6d0.js" crossorigin="anonymous"></script>
    <style>
        /* Header de la página */
        .page-header {
            max-width: 1400px;
            margin: 0 auto 3rem;
            text-align: center;
            padding: 2rem 0;
        }

        .page-header h2 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, var(--chocolate-dark), var(--gold));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0%, 100% { filter: hue-rotate(0deg); }
            50% { filter: hue-rotate(20deg); }
        }

        .page-header p {
            color: var(--chocolate-medium);
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }
        
        /* Botón de añadir */
        .add-button {
            display: inline-block;
            padding: 1.2rem 2.5rem;
            background: linear-gradient(135deg, #d4af37 0%, #f4a460 50%, #daa520 100%);
            color: var(--chocolate-dark);
            text-decoration: none;
            border-radius: 15px;
            font-weight: bold;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(212, 175, 55, 0.4);
        }

        .add-button:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 15px 40px rgba(212, 175, 55, 0.6);
        }

        /* Botones de acción */
        .action-buttons {
            display: flex;
            gap: 1rem;
        }

        .action-buttons button,
        .action-buttons a button {
            flex: 1;
            padding: 0.8rem;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
            font-size: 0.95rem;
        }

        .btn-edit {
            background: linear-gradient(135deg, #633810ff 0%, #ac8565ff 100%);
            color: white;
            box-shadow: 0 5px 15px rgba(79, 172, 254, 0.3);
        }

        .btn-edit:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(79, 172, 254, 0.5);
        }

        .btn-delete {
            background: linear-gradient(135deg, #ff6b9d 0%, #f5576c 100%);
            color: white;
            box-shadow: 0 5px 15px rgba(255, 107, 157, 0.3);
        }

        .btn-delete:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 107, 157, 0.5);
        }

        /* ⭐ Botón volver esquina izquierda */
        .back-button-fixed {
            position: fixed;
            top: 120px;
            left: 20px;
            padding: 1rem 1.5rem;
            background: rgba(61, 40, 23, 0.9);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            z-index: 999;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
        }

        .back-button-fixed:hover {
            background: var(--chocolate-dark);
            transform: translateX(-5px) scale(1.05);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
        }

        /* ⭐ Pantalla completa de eliminación exitosa */
        .delete-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #3d2817 0%, #5c4033 30%, #6b4423 60%, #8b6f47 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            animation: fadeIn 0.3s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .delete-message {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            padding: 4rem 3rem;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
            animation: scaleIn 0.5s ease-out;
            max-width: 500px;
        }

        @keyframes scaleIn {
            from {
                transform: scale(0.8);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .delete-icon {
            font-size: 5rem;
            margin-bottom: 1rem;
            animation: bounce 1s ease-in-out;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        .delete-message h2 {
            font-size: 2.5rem;
            color: #28a745;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #28a745, #20c997);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .delete-message p {
            font-size: 1.2rem;
            color: var(--chocolate-medium);
            margin-bottom: 0.5rem;
        }

        .delete-message .producto-nombre {
            font-weight: bold;
            color: var(--chocolate-dark);
            font-size: 1.4rem;
        }

        /* Mensaje cuando no hay productos */
        .no-products {
            text-align: center;
            padding: 4rem 2rem;
            max-width: 600px;
            margin: 0 auto;
        }

        .no-products h3 {
            font-size: 2rem;
            color: var(--chocolate-medium);
            margin-bottom: 1rem;
        }

        .no-products p {
            color: var(--chocolate-medium);
            font-size: 1.1rem;
            margin-bottom: 2rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .page-header h2 {
                font-size: 2.5rem;
            }

            .products-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .action-buttons {
                flex-direction: column;
            }

            .back-button-fixed {
                top: 100px;
                left: 10px;
                padding: 0.8rem 1.2rem;
                font-size: 0.9rem;
            }

            .delete-message {
                padding: 3rem 2rem;
                margin: 1rem;
            }

            .delete-message h2 {
                font-size: 2rem;
            }
        }
    </style>
    
    <?php if ($mensaje_eliminado): ?>
        <script>
            // Redirigir después de 2 segundos
            setTimeout(function() {
                window.location.href = 'manage-products.php';
            }, 2000);
        </script>
    <?php endif; ?>
</head>
<body>
    <!-- ⭐ Pantalla de eliminación exitosa -->
    <?php if ($mensaje_eliminado): ?>
        <div class="delete-overlay">
            <div class="delete-message">
                <div class="delete-icon">✅</div>
                <h2>¡Eliminado Exitosamente!</h2>
                <p>El producto</p>
                <p class="producto-nombre"><?= htmlspecialchars($producto_eliminado_nombre) ?></p>
                <p>ha sido eliminado correctamente</p>
                <p style="margin-top: 1.5rem; font-size: 0.95rem; opacity: 0.7;">Redirigiendo...</p>
            </div>
        </div>
    <?php else: ?>
        <!-- ⭐ Botón volver fijo en esquina -->
        <a href="chocolates.php" class="back-button-fixed">← Volver al Menú Principal</a>

        <div class="page-header">
            <h2>Gestionar Productos</h2>
            <p>Administra tu catálogo de chocolates</p>
            <a href="form-insertar.php" class="add-button"> <i class="fa-solid fa-cart-plus" style="color: #5b3a0b;"></i>Añadir Nuevo Producto</a>
        </div>

        <?php if (empty($productos)): ?>
            <div class="no-products">
                <h3>No hay productos todavía</h3>
                <p>Comienza agregando tu primer chocolate delicioso</p>
                <a href="form-insertar.php" class="add-button"><i class="fa-solid fa-cart-plus" style="color: #5b3a0b;"></i>Añadir Primer Producto</a>
            </div>
        <?php else: ?>
            <div class="products-grid">
                <?php foreach ($productos as $p): ?>
                    <div class="product-card">
                        <div class="product-image" style="background: url('<?= htmlspecialchars($p['imagen']) ?>') center/cover;"></div>
                        <div class="product-info">
                            <h3><?= htmlspecialchars($p['nombre']) ?></h3>
                            <p><?= htmlspecialchars($p['descripcion']) ?></p>
                            <div class="product-price">$<?= number_format($p['precio'],2) ?></div>
                            <div class="action-buttons">
                                <a href="edit-product.php?id=<?= $p['id'] ?>">
                                    <button class="btn-edit"><i class="fa-solid fa-pen-to-square" style="color: #ffffff;"></i> Editar</button>
                                </a>
                                <a href="manage-products.php?delete_id=<?= $p['id'] ?>" 
                                   onclick="return confirm('⚠️ ¿Estás seguro de eliminar este producto?\n\n<?= htmlspecialchars($p['nombre']) ?>')">
                                    <button class="btn-delete"><i class="fa-solid fa-trash-can" style="color: #ffffff;"></i>Eliminar</button>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</body>
</html>