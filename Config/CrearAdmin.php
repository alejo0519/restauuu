<?php
require_once 'conexion.php';

try {
    // Instanciar clase para la conexión
    $db = Database::connect();
    $email = "admin@gmail.com";
    $password = "123456789";

    // Consultar si existe
    $consul = $db->prepare("SELECT * FROM usuarios WHERE email = :email");
    $consul->execute([":email" => $email]);

    // Registrar los datos
    if (!$consul->fetch()) {
        $pass = password_hash($password, PASSWORD_BCRYPT);
        $sql = "INSERT INTO usuarios(nombre, email, contra, rolusu) 
                VALUES('admin', :email, :clave, 'Administrador')";
        $consult = $db->prepare($sql);
        $consult->execute([":email" => $email, ":clave" => $pass]);

        echo "Usuario administrador creado";
    } else {
        echo "Ya existe el admin";
    }
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
