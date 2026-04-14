<?php
session_start(); 
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['contactos'][$_POST['index']])) {
    unset($_SESSION['contactos'][$_POST['index']]); //elimina el contacto del array de contactos
    header('Location: homepage.php'); //redirecciona a homepage.php para mostrar la lista actualizada de contactos
    exit();
} {

}
?>