<?php
include_once 'Database.php';
session_start(); // Necesario para acceder a $_SESSION
if (!isset($_SESSION['user-id'])) {
    header('Location: index.php'); // Si el usuario no tiene una sesión activa, lo redirigimos a index.php para que inicie sesión
    exit();
}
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
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Contact</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootswatch/5.3.8/darkly/bootstrap.min.css"
        integrity="sha512-+uC0Ar9AG4/j/iF0Ug22TO9D17MAbD94K7J8h17EzXzN3D5kcOpYQdF4OuiLraHSibCVhz4DIcqwsDboRMVStg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="./static/css/index.css" />
</head>

<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg bg-dark" data-bs-theme="dark">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center gap-2 me-sm-4 ms-sm-4" href="home.php">
                <img src="static/img/logo.png" alt="logo">ContactsApp</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse mt-4 mt-sm-0" id="navbarNav">
                <div class="w-sm-25">
                    <ul class="navbar-nav d-flex w-100 gap-4 px-sm-2">
                        <li class="nav-item w-100">
                            <a class="w-100 btn btn-outline-warning" href="logout.php">Log Out</a>
                        </li>
                        <li class="nav-item w-100">
                            <a class="w-100 btn btn-outline-success" href="add.php">Add Contact</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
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