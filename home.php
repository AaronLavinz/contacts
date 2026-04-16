<?php
require_once 'Database.php';
session_start(); // Necesario para acceder a $_SESSION
if (!isset($_SESSION['user-id'])) {
  header('Location: index.php'); // Si el usuario no tiene una sesión activa, lo redirigimos a index.php para que inicie sesión
  exit();
}
$pageTitle = 'Contacts'; // Establecemos el título de la página para que se muestre en el navbar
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
include_once 'partials/head.php';
include_once 'partials/navbar.php';
?><main class="mt-5">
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