<?php
session_start();
if (isset($_SESSION['user-id'])) {
    header('Location: home.php'); // Si el usuario ya tiene una sesión activa, lo redirigimos a home.php
    exit();
}
$loggedOut = isset($_GET['logged_out']) && $_GET['logged_out'] === '1';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ContactsApp</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootswatch/5.3.8/darkly/bootstrap.min.css"
        integrity="sha512-+uC0Ar9AG4/j/iF0Ug22TO9D17MAbD94K7J8h17EzXzN3D5kcOpYQdF4OuiLraHSibCVhz4DIcqwsDboRMVStg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="./static/css/index.css" />
</head>

<body class="min-vh-100 d-flex justify-content-center align-items-center">
    <?php if ($loggedOut): ?>
        <div class="alert alert-primary alert-dismissible fade show position-absolute top-0 mt-5 w-100 text-center" style="max-width: 500px;" role="alert">
            Sesión cerrada correctamente
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <div class="card text-center border border-black flex-grow-1" style="max-width: 500px;">
        <div class="card-header">
            <h1 class="fs-2 text-light mb-0">ContactsApp</h1>
        </div>
        <img src="static/img/logo.png" class="card-img-top" alt="logo">
        <div class="card-body d-flex gap-3 gap-sm-4 p-sm-4">
            <a href="signup.php" class="btn btn-outline-success w-100">Sign Up</a>
            <a href="login.php" class="btn btn-outline-warning w-100">Log In</a>
        </div>
    <script src="./static/js/flash-autodismiss.js"></script>
</body>

</html>