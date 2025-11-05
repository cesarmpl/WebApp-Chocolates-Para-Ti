<?php
// parameters
$dsn = 'mysql:host=localhost;port=3306;dbname=SIS145';
$username = 'cesar';
$password = 'Strong@@password123';
$options = [];

// set connection
$pdo = new PDO($dsn, $username, $password, $options);

// prepare query
$statement = $pdo->prepare("SELECT * FROM Producto");
$statement->execute();

// print results
/* while ($result = $statement->fetch()) {
    echo $result['nombre'] . '<br>';
} */
?>
