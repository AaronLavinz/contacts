<?php
require_once 'Database.php';
session_start();
if (!isset($_SESSION['user-id'])) {
    header('Location: index.php'); // Si el usuario no tiene una sesión activa, lo redirigimos a index.php para que inicie sesión
    exit();
}
$error = null;
$contacto = null;
if ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_GET['id'])) {
    try {
        $contacto = [
            'id' => $_GET['id'],
            'usuario_id' => $_SESSION['user-id']
        ];
        $conn = Database::getInstance()->getConnection();
        $query = "SELECT id, name, phone FROM contactos WHERE id = :id AND usuario_id = :usuario_id";
        $stmt = $conn->prepare($query);
        $stmt->execute(['id' => $_GET['id'], 'usuario_id' => $_SESSION['user-id']]);
        $contacto = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$contacto) {
            header('Location: home.php'); // Si no se encuentra el contacto o no pertenece al usuario, redirigimos a home.php
            exit();
        }
    } catch (PDOException $e) {
        header('Location: home.php'); // En caso de error con la base de datos, redirigimos a home.php
        exit();
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['contact-id']) && isset($_POST['old-name']) && isset($_POST['old-phone']) && isset($_POST['contact-name']) && isset($_POST['contact-phone'])) {
        $contacto = [
            'id' => trim($_POST['contact-id']),
            'name' => trim($_POST['contact-name']),
            'phone' => trim($_POST['contact-phone']),
            'old_name' => trim($_POST['old-name']),
            'old_phone' => trim($_POST['old-phone']),
        ];
        if (empty($contacto['name']) || empty($contacto['phone'])) {
            $error = 'Please fill in all fields';
            $contacto = [
                'id' => $contacto['id'],
                'name' => $contacto['old_name'],
                'phone' => $contacto['old_phone'],
            ];
        } else {
            $contacto = [
                'id' => $contacto['id'],
                'name' => $contacto['name'],
                'phone' => $contacto['phone'],
                'usuario_id' => $_SESSION['user-id']
            ];
            try {
                $conn = Database::getInstance()->getConnection();
                $query = "UPDATE contactos SET name = :name, phone = :phone WHERE id = :id AND usuario_id = :usuario_id";
                $stmt = $conn->prepare($query);
                $stmt->execute($contacto);
                $_SESSION['flash'] = [
                    'mensaje' => 'Contacto <strong>' . htmlspecialchars($contacto['name']) . '</strong> actualizado',
                    'tipo' => 'primary'
                ];
                header('Location: home.php');
                exit();
            } catch (PDOException $e) {
                $error = 'Internal error, try again later'; //No damos detalles del error al usuario por seguridad, pero podríamos loguearlo en un archivo de logs para depuración
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Contact</title>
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
                        <form method="POST" action="edit.php" class="card-body d-flex flex-column gap-3">
                            <input type="hidden" name="contact-id" value="<?= htmlspecialchars($contacto['id']) ?>">
                            <input type="hidden" name="old-name" value="<?= htmlspecialchars($contacto['name']) ?>">
                            <input type="hidden" name="old-phone" value="<?= htmlspecialchars($contacto['phone']) ?>">
                            <input type="text" class="form-control text-center border border-black bg-dark text-white" name="contact-name" value="<?= htmlspecialchars($contacto['name']) ?>">
                            <input type="tel" class="form-control text-center border border-black bg-dark text-white" name="contact-phone" value="<?= htmlspecialchars($contacto['phone']) ?>">
                            <div class="d-flex justify-content-between gap-3">
                                <button type="submit" class="btn btn-outline-info w-100">Confirm</button>
                                <a href="home.php" class="btn btn-outline-danger w-100">Cancel</a>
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