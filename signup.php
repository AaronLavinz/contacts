<?php
require_once 'Database.php';
session_start();
if (isset($_SESSION['user-id'])) {
  header('Location: home.php'); // Si el usuario ya tiene una sesión activa, lo redirigimos a home.php
  exit();
}
$error = null;
$username = '';
$password = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = isset($_POST['username']) ? trim($_POST['username']) : '';
  $password = isset($_POST['password']) ? $_POST['password'] : '';
  if (empty($username) || empty($password)) {
    $error = 'Please fill in all fields';
  } else {
    try {
      $conn = Database::getInstance()->getConnection();
      $query = "SELECT id FROM usuarios WHERE username = :username";
      $stmt = $conn->prepare($query);
      $stmt->execute(['username' => trim($_POST['username'])]);
      if ($stmt->fetch()) {
        $error = 'Username already exists';
      } else {
        $query = "INSERT INTO usuarios (username, password) VALUES (:username, :password)";
        $stmt = $conn->prepare($query);
        $stmt->execute(['username' => trim($_POST['username']), 'password' => password_hash($_POST['password'], PASSWORD_DEFAULT)]);
        $_SESSION['user-id'] = $conn->lastInsertId();
        $_SESSION['flash'] = [
          'mensaje' => 'Hola <strong>' . htmlspecialchars($_POST['username']) . '</strong>' . ', empieza a agregar tus contactos!',
          'tipo' => 'primary'
        ];
        header('Location: home.php');
        exit();
      }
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
  <title>Sign Up</title>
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
      <h1 class="fs-2 text-light mb-0">Sign Up</h1>
    </div>
    <img src="static/img/logo.png" class="card-img-top" alt="logo">
    <form method="POST" action="signup.php" class="card-body d-flex flex-column gap-3 gap-sm-4 p-sm-4">
      <input type="text" class="form-control text-center border border-black bg-dark text-white" name="username" value="<?= htmlspecialchars($username) ?>" placeholder="Your username">
      <input type="password" class="form-control text-center border border-black bg-dark text-white" name="password" value="<?= htmlspecialchars($password) ?>" placeholder="Your password">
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