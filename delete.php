<?php
require_once 'Database.php';
session_start();
if (!isset($_SESSION['user-id'])) {
    header('Location: index.php'); // Si el usuario no tiene una sesión activa, lo redirigimos a index.php para que inicie sesión
    exit();
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_POST['id'])) {
    // Aquí iría la lógica para eliminar el contacto de la base de datos
    try {
        $conn = Database::getInstance()->getConnection();
        $query = 'DELETE FROM contactos WHERE id = ? AND usuario_id = ?'; // Aseguramos que el contacto a eliminar pertenece al usuario logueado
        $stmt = $conn->prepare($query);
        $stmt->execute([$_POST['id'], $_SESSION['user-id']]);

        header('Location: home.php'); //redirecciona a home.php para mostrar la lista actualizada de contactos
        exit();

    } catch (PDOException $e) {
        exit();
    }
} else {
    header('Location: home.php'); // Si no se recibe un ID válido o no es una petición POST, redirigimos al usuario de vuelta a home.php
    exit();
}
