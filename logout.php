<?php
session_start();
session_destroy(); // destruimos la sesión, eliminando así el user-id y cualquier otro dato almacenado en la sesión
header('Location: index.php'); // redireccionamos al usuario a la página de inicio después de cerrar sesión
exit();