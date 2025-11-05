<?php
session_start();
include("bd.php"); 
$email = $_POST['email'];
$password = sha1($_POST['password']); 

$sql = "SELECT email, rol FROM usuarios WHERE email = :email AND password = :password";
$stmt = $pdo->prepare($sql);  // ← aquí cambiamos $con por $pdo

$stmt->bindParam(':email', $email);
$stmt->bindParam(':password', $password);

$stmt->execute();

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    $_SESSION['email'] = $user['email'];
    $_SESSION['rol'] = $user['rol'];
    header("Location: chocolates.php");
    exit;
} else {
    echo "Error: datos de autenticación incorrectos";
    ?>
    <meta http-equiv="refresh" content="3;url=form-login.html">
    <?php
}
?>
