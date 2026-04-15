<?php
require_once 'Database.php';
session_start();
if (!isset($_SESSION['user-id'])) {
    header('Location: index.php'); // Si el usuario no tiene una sesión activa, lo redirigimos a index.php para que inicie sesión
    exit();
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_POST['id'])) {
    try {
        $conn = Database::getInstance()->getConnection();
        $query = 'SELECT name FROM contactos WHERE id = ? AND usuario_id = ?';
        $stmt = $conn->prepare($query);
        $stmt->execute([$_POST['id'], $_SESSION['user-id']]);
        $contacto = $stmt->fetch(PDO::FETCH_ASSOC);

        $query = 'DELETE FROM contactos WHERE id = ? AND usuario_id = ?';
        $stmt = $conn->prepare($query);
        $stmt->execute([$_POST['id'], $_SESSION['user-id']]);

        $_SESSION['flash'] = [
            'mensaje' => 'Contacto <strong>' . htmlspecialchars($contacto['name']) . '</strong> eliminado',
            'tipo' => 'danger'
        ];
        header('Location: home.php');
        exit();

    } catch (PDOException $e) {
        exit();
    }
} else {
    header('Location: home.php'); // Si no se recibe un ID válido o no es una petición POST, redirigimos al usuario de vuelta a home.php
    exit();
}
