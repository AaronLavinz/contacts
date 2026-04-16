<?php
session_start();
if (isset($_SESSION['user-id'])) {
    header('Location: home.php'); // Si el usuario ya tiene una sesión activa, lo redirigimos a home.php
    exit();
}
$loggedOut = isset($_GET['logged_out']) && $_GET['logged_out'] === '1';
include_once 'partials/head.php';
?>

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