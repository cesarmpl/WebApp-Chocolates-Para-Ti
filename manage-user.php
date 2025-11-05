<?php
session_start();
include("bd.php");
include("proteger.php");
include("permiso.php"); // Solo admin

$mensaje = "";
$tipo_mensaje = "";

// Crear nuevo usuario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'crear') {
    $email = trim($_POST['email']);
    $password = sha1($_POST['password']); // usamos sha1 porque tu login usa sha1
    $rol = $_POST['rol'];

    $stmt = $pdo->prepare("INSERT INTO usuarios (email, password, rol) VALUES (?, ?, ?)");
    $stmt->execute([$email, $password, $rol]);

    $mensaje = "Usuario creado correctamente";
    $tipo_mensaje = "crear";
}

// Eliminar usuario
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    
    // Obtener email antes de eliminar
    $stmt_email = $pdo->prepare("SELECT email FROM usuarios WHERE id = ?");
    $stmt_email->execute([$delete_id]);
    $usuario_eliminado = $stmt_email->fetch();
    
    $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
    $stmt->execute([$delete_id]);
    
    $mensaje = $usuario_eliminado['email'] ?? 'Usuario';
    $tipo_mensaje = "eliminar";
}

// Obtener datos del usuario a editar
$usuario_editar = null;
if (isset($_GET['edit_id'])) {
    $edit_id = intval($_GET['edit_id']);
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
    $stmt->execute([$edit_id]);
    $usuario_editar = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Actualizar usuario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'editar') {
    $id = intval($_POST['id']);
    $email = trim($_POST['email']);
    $rol = $_POST['rol'];

    if (!empty($_POST['password'])) {
        $password = sha1($_POST['password']);
        $stmt = $pdo->prepare("UPDATE usuarios SET email=?, password=?, rol=? WHERE id=?");
        $stmt->execute([$email, $password, $rol, $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE usuarios SET email=?, rol=? WHERE id=?");
        $stmt->execute([$email, $rol, $id]);
    }

    $mensaje = "Usuario actualizado correctamente";
    $tipo_mensaje = "editar";
}

// Obtener lista actualizada
$stmt = $pdo->query("SELECT id, email, rol FROM usuarios ORDER BY id DESC");
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Usuarios - Chocolates Para Ti</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" type="image/png" sizes="32x32" href="https://www.chocolatesparati.net/wp-content/themes/masterbip/inc/favicon/favicon-32x32.png">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap');

        body { 
            font-family: 'Poppins', sans-serif; 
            background: linear-gradient(180deg, var(--cream) 0%, #fff 100%);
            padding: 2rem 5%;
            min-height: 100vh;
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

        /* Header de la página */
        .page-header { 
            text-align: center; 
            padding: 2rem 0;
            max-width: 1200px;
            margin: 0 auto 3rem;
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
        }

        /* Pantalla de overlay para mensajes */
        .message-overlay {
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

        .message-box {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            padding: 4rem 3rem;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
            animation: scaleIn 0.5s ease-out;
            max-width: 500px;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes scaleIn {
            from { transform: scale(0.8); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .message-icon {
            font-size: 5rem;
            margin-bottom: 1rem;
            animation: bounce 1s ease-in-out;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        .message-box h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .message-box.success h2 {
            color: #28a745;
            background: linear-gradient(135deg, #28a745, #20c997);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .message-box p {
            font-size: 1.2rem;
            color: var(--chocolate-medium);
            margin-bottom: 0.5rem;
        }

        .message-box .detail {
            font-weight: bold;
            color: var(--chocolate-dark);
            font-size: 1.4rem;
        }

        /* Formulario */
        .form-container {
            max-width: 600px;
            margin: 2rem auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 2.5rem;
            border-radius: 25px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
        }

        .form-container h3 { 
            margin-bottom: 1.5rem; 
            color: var(--chocolate-dark);
            font-size: 1.8rem;
        }

        .form-group {
            margin-bottom: 1.2rem;
        }

        .form-container label {
            display: block;
            color: var(--chocolate-dark);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .form-container input, 
        .form-container select {
            width: 100%;
            padding: 1rem;
            margin: 0;
            border-radius: 12px;
            border: 2px solid var(--cream);
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(245, 230, 211, 0.3);
        }

        .form-container input:focus, 
        .form-container select:focus {
            outline: none;
            border-color: var(--gold);
            background: white;
            box-shadow: 0 0 15px rgba(212, 175, 55, 0.3);
        }

        .form-container button {
            background: linear-gradient(135deg, #d4af37, #f4a460, #daa520);
            border: none;
            color: var(--chocolate-dark);
            font-weight: bold;
            padding: 1rem 2.5rem;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
            font-size: 1.1rem;
            box-shadow: 0 5px 20px rgba(212, 175, 55, 0.4);
        }

        .form-container button:hover { 
            transform: translateY(-3px); 
            box-shadow: 0 8px 25px rgba(212, 175, 55, 0.6);
        }

        .cancel-link {
            margin-left: 1rem;
            color: var(--chocolate-dark);
            text-decoration: none;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .cancel-link:hover {
            background: rgba(61, 40, 23, 0.1);
        }

        /* Tabla de usuarios */
        .users-table-container {
            max-width: 1200px;
            margin: 3rem auto;
            background: white;
            border-radius: 25px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        table { 
            width: 100%; 
            border-collapse: collapse;
        }

        th, td { 
            padding: 1.2rem; 
            text-align: center; 
        }

        th { 
            background: var(--chocolate-dark); 
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 1px;
        }

        tbody tr {
            border-bottom: 1px solid var(--cream);
            transition: all 0.3s ease;
        }

        tbody tr:hover { 
            background: rgba(245, 230, 211, 0.3);
            transform: scale(1.01);
        }

        .badge-rol {
            display: inline-block;
            padding: 0.3rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .badge-admin {
            background: linear-gradient(135deg, #8b5cf6, #a78bfa);
            color: white;
        }

        .badge-user {
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            color: white;
        }

        .btn-delete, .btn-edit {
            border: none;
            color: white;
            padding: 0.6rem 1.2rem;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            margin: 0 0.3rem;
        }

        .btn-edit { 
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            box-shadow: 0 4px 12px rgba(79, 172, 254, 0.3);
        }

        .btn-delete { 
            background: linear-gradient(135deg, #ff6b9d, #f5576c);
            box-shadow: 0 4px 12px rgba(255, 107, 157, 0.3);
        }

        .btn-edit:hover, .btn-delete:hover { 
            transform: translateY(-2px); 
        }

        .btn-edit:hover {
            box-shadow: 0 6px 16px rgba(79, 172, 254, 0.5);
        }

        .btn-delete:hover {
            box-shadow: 0 6px 16px rgba(255, 107, 157, 0.5);
        }

        .no-users {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--chocolate-medium);
        }

        .no-users h3 {
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .page-header h2 {
                font-size: 2.5rem;
            }

            .back-button-fixed {
                top: 100px;
                left: 10px;
                padding: 0.8rem 1.2rem;
                font-size: 0.9rem;
            }

            table {
                font-size: 0.9rem;
            }

            th, td {
                padding: 0.8rem 0.5rem;
            }

            .btn-edit, .btn-delete {
                padding: 0.5rem 0.8rem;
                font-size: 0.85rem;
                display: block;
                margin: 0.3rem auto;
            }
        }
    </style>

    <?php if ($tipo_mensaje === 'eliminar'): ?>
        <script>
            setTimeout(function() {
                window.location.href = 'manage-users.php';
            }, 2000);
        </script>
    <?php endif; ?>
</head>
<body>
    <!-- Overlay de mensajes -->
    <?php if ($tipo_mensaje === 'eliminar'): ?>
        <div class="message-overlay">
            <div class="message-box success">
                <div class="message-icon">✅</div>
                <h2>¡Usuario Eliminado!</h2>
                <p>El usuario</p>
                <p class="detail"><?= htmlspecialchars($mensaje) ?></p>
                <p>ha sido eliminado correctamente</p>
                <p style="margin-top: 1.5rem; font-size: 0.95rem; opacity: 0.7;">Redirigiendo...</p>
            </div>
        </div>
    <?php else: ?>
        <!-- Botón volver fijo -->
        <a href="chocolates.php" class="back-button-fixed">← Volver al Menú</a>

        <!-- Header -->
        <div class="page-header">
            <h2>👥 Gestionar Usuarios</h2>
            <p>Administra los accesos de tu sistema</p>
        </div>

        <!-- Mensaje de éxito (crear/editar) -->
        <?php if (!empty($mensaje) && $tipo_mensaje !== 'eliminar'): ?>
            <div style="max-width: 600px; margin: 0 auto 2rem; padding: 1.5rem; background: linear-gradient(135deg, #d4edda, #c3e6cb); color: #155724; border: 2px solid #28a745; border-radius: 15px; text-align: center; font-weight: 600;">
                ✅ <?= htmlspecialchars($mensaje) ?>
            </div>
        <?php endif; ?>

        <!-- Formulario -->
        <div class="form-container">
            <?php if ($usuario_editar): ?>
                <h3>✏️ Editar Usuario</h3>
                <form method="POST">
                    <input type="hidden" name="accion" value="editar">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($usuario_editar['id']) ?>">
                    
                    <div class="form-group">
                        <label>Correo Electrónico</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($usuario_editar['email']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Nueva Contraseña (dejar vacío para no cambiar)</label>
                        <input type="password" name="password" placeholder="Nueva contraseña (opcional)">
                    </div>

                    <div class="form-group">
                        <label>Rol</label>
                        <select name="rol" required>
                            <option value="admin" <?= $usuario_editar['rol'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                            <option value="user" <?= $usuario_editar['rol'] === 'user' ? 'selected' : '' ?>>User</option>
                        </select>
                    </div>

                    <button type="submit">Actualizar Usuario</button>
                    <a href="manage-users.php" class="cancel-link">Cancelar</a>
                </form>
            <?php else: ?>
                <h3>➕ Crear Nuevo Usuario</h3>
                <form method="POST">
                    <input type="hidden" name="accion" value="crear">
                    
                    <div class="form-group">
                        <label>Correo Electrónico</label>
                        <input type="email" name="email" placeholder="usuario@ejemplo.com" required>
                    </div>

                    <div class="form-group">
                        <label>Contraseña</label>
                        <input type="password" name="password" placeholder="Contraseña segura" required>
                    </div>

                    <div class="form-group">
                        <label>Rol</label>
                        <select name="rol" required>
                            <option value="">Seleccionar rol</option>
                            <option value="admin">Admin</option>
                            <option value="user">User</option>
                        </select>
                    </div>

                    <button type="submit">Crear Usuario</button>
                </form>
            <?php endif; ?>
        </div>

        <!-- Tabla de usuarios -->
        <?php if (empty($usuarios)): ?>
            <div class="no-users">
                <h3>No hay usuarios registrados</h3>
                <p>Crea el primer usuario usando el formulario de arriba</p>
            </div>
        <?php else: ?>
            <div class="users-table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Email</th>
                            <th>Rol</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $u): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($u['id']) ?></strong></td>
                            <td><?= htmlspecialchars($u['email']) ?></td>
                            <td>
                                <span class="badge-rol <?= $u['rol'] === 'admin' ? 'badge-admin' : 'badge-user' ?>">
                                    <?= htmlspecialchars($u['rol']) ?>
                                </span>
                            </td>
                            <td>
                                <a href="manage-users.php?edit_id=<?= $u['id'] ?>">
                                    <button class="btn-edit">✏️ Editar</button>
                                </a>
                                <a href="manage-users.php?delete_id=<?= $u['id'] ?>" 
                                   onclick="return confirm('⚠️ ¿Seguro que quieres eliminar el usuario:\n\n<?= htmlspecialchars($u['email']) ?>?')">
                                   <button class="btn-delete">🗑️ Eliminar</button>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</body>
</html>