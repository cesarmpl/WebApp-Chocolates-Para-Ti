<?php
include("bd.php");  // tu conexión PDO

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = sha1($_POST['password']); // mismo método que el login
    $rol = 'user'; // rol por defecto

    // Verificar si ya existe ese correo
    $check = $pdo->prepare("SELECT email FROM usuarios WHERE email = :email");
    $check->execute([':email' => $email]);
    if ($check->fetch()) {
        echo "Este correo ya está registrado.";
        echo '<meta http-equiv="refresh" content="3;url=registro.html">';
        exit;
    }

    // Insertar nuevo usuario
    $sql = "INSERT INTO usuarios (email, password, rol) VALUES (:email, :password, :rol)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':email' => $email,
        ':password' => $password,
        ':rol' => $rol
    ]);

    echo "Cuenta creada exitosamente. Redirigiendo al login...";
    echo '<meta http-equiv="refresh" content="2;url=form-login.html">';
}
?>
