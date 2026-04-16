<?php
require_once 'Database.php';
session_start(); // Necesario para acceder a $_SESSION
if (!isset($_SESSION['user-id'])) {
  header('Location: index.php'); // Si el usuario no tiene una sesión activa, lo redirigimos a index.php para que inicie sesión
  exit();
}
$contactos = [];
$flash = null;
if (isset($_SESSION['flash'])) {
  $flash = $_SESSION['flash'];
  unset($_SESSION['flash']);
}
if (isset($_SESSION['error'])) {
  unset($_SESSION['error']);
} else {
  try {
    $conn = Database::getInstance()->getConnection();
    $query = 'SELECT id, name, phone FROM contactos WHERE usuario_id = ?';
    $stmt = $conn->prepare($query);
    $stmt->execute([$_SESSION['user-id']]); // obtenemos solo los contactos del usuario logueado
    $contactos = $stmt->fetchAll(PDO::FETCH_ASSOC); // obtenemos un array de arrays, cada array es un array asociativo con las claves 'id', 'name' y 'phone'
  } catch (PDOException $e) {
    $_SESSION['error'] = true;
    $_SESSION['flash'] = [
      'mensaje' => 'Internal error, try again later',
      'tipo' => 'danger'
    ];
    header('Location: home.php'); // redirigimos a home.php para mostrar el mensaje de error
    exit();
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contacts</title>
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

  <main class="mt-5">
    <?php if ($flash): ?>
      <div class="container">
        <div class="alert alert-<?= $flash['tipo'] ?> alert-dismissible fade show" role="alert">
          <?= $flash['mensaje'] ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      </div>
    <?php endif; ?>
    <div class="container">
      <!-- Definimos el comportamiento responsivo una sola vez en el padre -->
      <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
        <?php foreach ($contactos as $contacto): ?>
          <!-- contacto  -->
          <div class="col">
            <div class="card text-center border border-black">
              <img src="static/img/default.profile-image.png" class="card-img-top" alt="...">
              <form method="POST" action="delete.php" class="card-body">
                <input type="hidden" name="id" value="<?= htmlspecialchars($contacto['id']) ?>"> <!-- input oculto para enviar el index del contacto a eliminar -->
                <h5 class="card-title"><?= htmlspecialchars($contacto['name']) ?></h5>
                <p class="card-text"><?= htmlspecialchars($contacto['phone']) ?></p>
                <div class="d-flex justify-content-between gap-3">
                  <a href="edit.php?id=<?= htmlspecialchars($contacto['id']) ?>" class="btn btn-outline-info w-100">Edit</a>
                  <button type="submit" class="btn btn-outline-danger w-100">Delete</button>
                </div>
              </form>
            </div>
          </div>
          <!-- contacto  -->
        <?php endforeach ?>
      </div>
    </div>
  </main>
  <script src="./static/js/flash-autodismiss.js"></script>
</body>

</html>