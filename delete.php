<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (file_exists('contactos.json')) {
        $contactos = json_decode(file_get_contents('contactos.json'), true); //cargamos los contactos desde el archivo JSON como array asociativo
        if (is_array($contactos)) {
            unset($contactos[$_POST['index']]); //elimina el contacto del array de contactos
            file_put_contents('contactos.json', json_encode($contactos)); //guarda el array actualizado en el archivo JSON
        }
    }
}
header('Location: index.php'); // Si no se recibió un POST válido, redirecciona a index.php
exit();
