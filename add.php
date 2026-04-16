<?php
include_once 'Database.php';
session_start(); // Necesario para acceder a $_SESSION
if (!isset($_SESSION['user-id'])) {
    header('Location: index.php'); // Si el usuario no tiene una sesión activa, lo redirigimos a index.php para que inicie sesión
    exit();
}
$pageTitle = 'Add Contact'; // Establecemos el título de la página para que se muestre en el navbar
$error = null;
$contact_name = '';
$contact_phone = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $contact_name = isset($_POST['name']) ? $_POST['name'] : '';
    $contact_phone = isset($_POST['phone']) ? $_POST['phone'] : '';
    if (!empty($contact_name) && !empty($contact_phone)) {
        try {
            $conn = Database::getInstance()->getConnection();
            //en esta ocasión usamos placeholders posicionales (?) en lugar de nombrados (:name)
            $query = 'INSERT INTO contactos (usuario_id, name, phone) VALUES (?, ?, ?)';
            $stmt = $conn->prepare($query);
            //pasamos los valores como un array no asociativo en el mismo orden que los placeholders
            $stmt->execute([$_SESSION['user-id'], $contact_name, $contact_phone]);
            $_SESSION['flash'] = [
                'mensaje' => 'Contacto <strong>' . htmlspecialchars($contact_name) . '</strong> agregado',
                'tipo' => 'success'
            ];
            header('Location: home.php');
            exit(); // Asegura que el script se detenga después de redirigir
        } catch (PDOException $e) {
            $error = 'Internal error, try again later'; //No damos detalles del error al usuario por seguridad, pero podríamos loguearlo en un archivo de logs para depuración
        }
    } else {
        $error = 'Please fill in all fields';
    }
}
include_once 'partials/head.php';
include_once 'partials/navbar.php';
?>
<main class="flex-grow-1 d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center align-items-center row-cols-1 row-cols-sm-1 row-cols-md-2 row-cols-lg-3 g-4 ">
            <!-- formulario -->
            <div class="col">
                <div class="card border border-black">
                    <img src="static/img/default.profile-image.png" class="card-img-top" alt="...">
                    <form method="POST" action="add.php" class="card-body d-flex flex-column gap-3">
                        <input type="text" class="form-control text-center border border-black bg-dark text-white" name="name" id="name" placeholder="Name" value="<?= !empty($contact_name) ? htmlspecialchars($contact_name) : '' ?>">
                        <input type="tel" class="form-control text-center border border-black bg-dark text-white" name="phone" id="phone" placeholder="Phone" value="<?= !empty($contact_phone) ? htmlspecialchars($contact_phone) : '' ?>">
                        <div class="d-flex justify-content-between gap-3">
                            <button type="submit" class="btn btn-outline-success w-100">Add</button>
                            <a href="home.php" class="btn btn-outline-warning w-100">Cancel</a>
                        </div>
                    </form>
                    <?php if ($error): ?>
                        <div class="card-footer alert alert-danger m-0 text-center"><?= $error ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>
</body>

</html>