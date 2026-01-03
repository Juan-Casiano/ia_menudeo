<?php
// public/crear_admin.php

// 1. Cargamos configuración
require '../config/db.php';
$db = (new Database())->connect();

// 2. Datos del Admin
$nombre = "Administrador";
$email = "admin@ejemplo.com";
$password_real = "12345678"; // <--- Esta será tu contraseña para entrar

// 3. Encriptamos la contraseña (Lo que realmente se guarda)
$password_hash = password_hash($password_real, PASSWORD_BCRYPT);

try {
    // 4. Insertamos en la base de datos
    $sql = "INSERT INTO usuarios (nombre, email, password, saldo) VALUES (:nom, :mail, :pass, 0)";
    $stmt = $db->prepare($sql);
    $stmt->execute([
        ':nom' => $nombre,
        ':mail' => $email,
        ':pass' => $password_hash
    ]);

    echo "<h1>¡Usuario creado con éxito!</h1>";
    echo "<p>Email: $email</p>";
    echo "<p>Password: $password_real</p>";
    echo "<br><a href='index.php'>Ir al Login</a>";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>