<?php
require_once 'Database.php';
session_start();
if (isset($_SESSION['user-id'])) {
    header('Location: home.php'); // Si el usuario ya tiene una sesión activa, lo redirigimos a home.php
    exit();
}
$error = null;
$username = ''; 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    if (empty($username) || empty($password)) {
        $error = 'Please fill in all fields';
    } else {
        try {
            $conn = Database::getInstance()->getConnection();

            //Obtenemos el hash de la contraseña del usuario que se quiere loguear y su id
            $query = "SELECT password, id FROM usuarios WHERE username = ?";
            $stmt = $conn->prepare($query);
            $stmt->execute([$username]);
            //obtenemos cada fila como un array asociativo, con el nombre de las columnas como claves
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            //mediante cortocircuito comprobamos si el usuario existe y posteriormente si la contraseña introducida coincide con el hash de su contraseña
            if ($result && password_verify($password, $result['password'])) {
                $_SESSION['user-id'] = $result['id']; // Guardamos el ID del usuario en la sesión para identificarlo en futuras peticiones
                //nos vamos al homepage
                header('Location: home.php');
                exit();
            } else {
                $error = 'Invalid credentials';
            }
            //capturamos cualquier error que pueda ocurrir durante la conexión o la consulta a la base de datos
        } catch (PDOException $e) {
            $error = 'Internal error, try again later'; //No damos detalles del error al usuario por seguridad, pero podríamos loguearlo en un archivo de logs para depuración
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootswatch/5.3.8/darkly/bootstrap.min.css"
        integrity="sha512-+uC0Ar9AG4/j/iF0Ug22TO9D17MAbD94K7J8h17EzXzN3D5kcOpYQdF4OuiLraHSibCVhz4DIcqwsDboRMVStg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="./static/css/index.css" />
</head>

<body class="min-vh-100 d-flex justify-content-center align-items-center">
    <div class="card text-center border border-black flex-grow-1" style="max-width: 500px;">
        <div class="card-header">
            <h1 class="fs-2 text-light mb-0">Log In</h1>
        </div>
        <img src="static/img/logo.png" class="card-img-top" alt="logo">
        <form method="POST" action="login.php" class="card-body d-flex flex-column gap-3 gap-sm-4 p-sm-4">
            <input type="text" class="form-control text-center border border-black bg-dark text-white" name="username" value="<?= htmlspecialchars($username) ?>" placeholder="Your username">
            <input type="password" class="form-control text-center border border-black bg-dark text-white" name="password" " id="password" placeholder="Your password">
            <div class="d-flex justify-content-between gap-3">
                <button type="submit" class="btn btn-outline-success w-100">Submit</button>
                <a href="index.php" class="btn btn-outline-warning w-100">Cancel</a>
            </div>
        </form>
        <?php if ($error): ?>
            <div class="card-footer alert alert-danger mt-0 mb-0"><?= $error ?></div>
        <?php endif; ?>
    </div>
</body>

</html>