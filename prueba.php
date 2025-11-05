<?php
session_start();
include("bd.php");
include("proteger.php");
include("permiso.php"); // Solo admin

// Si se recibe acción de eliminar
$mensaje_eliminado = false;
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Productos - Chocolates Para Ti</title>
    <link rel="icon" type="image/png" sizes="32x32" href="https://www.chocolatesparati.net/wp-content/themes/masterbip/inc/favicon/favicon-32x32.png">
    <link rel="stylesheet" href="styles.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(180deg, var(--cream) 0%, #fff 100%);
            padding: 2rem 5%;
            min-height: 100vh;
        }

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

        /* Mensaje de éxito */
        .mensaje-exito {
            max-width: 1400px;
            margin: 0 auto 2rem;
            padding: 1.5rem;
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            color: #155724;
            border: 2px solid #28a745;
            border-radius: 15px;
            text-align: center;
            font-weight: 600;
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

        /* Grid de productos */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 2.5rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Tarjeta de producto */
        .product-card {
            background: white;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            transition: all 0.4s ease;
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        }

        .product-image {
            height: 250px;
            background: center/cover !important;
            position: relative;
            overflow: hidden;
        }

        .product-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(61, 40, 23, 0.1), rgba(107, 68, 35, 0.1));
            transition: all 0.4s ease;
        }

        .product-card:hover .product-image::before {
            background: rgba(0,0,0,0.2);
        }

        .product-info {
            padding: 1.5rem;
        }

        .product-info h3 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: var(--chocolate-dark);
        }

        .product-info p {
            color: var(--chocolate-medium);
            margin-bottom: 1rem;
            line-height: 1.6;
            font-size: 0.95rem;
        }

        .product-price {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--gold);
            margin-bottom: 1.5rem;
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
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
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

        /* Botón volver */
        .back-button {
            display: inline-block;
            margin: 3rem auto 0;
            padding: 1rem 2rem;
            background: rgba(61, 40, 23, 0.1);
            color: var(--chocolate-dark);
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-align: center;
        }

        .back-button:hover {
            background: rgba(61, 40, 23, 0.2);
            transform: translateX(-5px);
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
        }

        /* ID del producto */
        .product-id {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(255, 255, 255, 0.9);
            color: var(--chocolate-dark);
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            z-index: 10;
        }
    </style>
</head>
<body>
    <div class="page-header">
        <h2>🍫 Gestionar Productos</h2>
        <p>Administra tu catálogo de chocolates</p>
        <a href="form-insertar.php" class="add-button">➕ Añadir Nuevo Producto</a>
    </div>

    <?php if ($mensaje_eliminado): ?>
        <div class="mensaje-exito">
            ✅ Producto eliminado correctamente
        </div>
    <?php endif; ?>

    <?php if (empty($productos)): ?>
        <div class="no-products">
            <h3>No hay productos todavía</h3>
            <p>Comienza agregando tu primer chocolate delicioso</p>
            <a href="form-insertar.php" class="add-button">➕ Añadir Primer Producto</a>
        </div>
    <?php else: ?>
        <div class="products-grid">
            <?php foreach ($productos as $p): ?>
                <div class="product-card">
                    <span class="product-id">ID: <?= $p['id'] ?></span>
                    <div class="product-image" style="background: url('<?= htmlspecialchars($p['imagen']) ?>') center/cover;"></div>
                    <div class="product-info">
                        <h3><?= htmlspecialchars($p['nombre']) ?></h3>
                        <p><?= htmlspecialchars($p['descripcion']) ?></p>
                        <div class="product-price">$<?= number_format($p['precio'], 2) ?></div>
                        
                        <div class="action-buttons">
                            <a href="edit-product.php?id=<?= $p['id'] ?>">
                                <button class="btn-edit">✏️ Editar</button>
                            </a>
                            <a href="manage-products.php?delete_id=<?= $p['id'] ?>" 
                               onclick="return confirm('⚠️ ¿Estás seguro de eliminar este producto?\n\n<?= htmlspecialchars($p['nombre']) ?>')">
                                <button class="btn-delete">🗑️ Eliminar</button>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div style="text-align: center;">
        <a href="chocolates.php" class="back-button">← Volver al Catálogo Principal</a>
    </div>
</body>
</html>