<?php

function desconectar()
{
    $_SESSION = [];
    session_destroy();
    header("Location: index.php");
    exit();
}

function login()
{
    if (usuario_conectado()) {
        header("Location: index.php?controlador=productos&action=home");
        exit();
    }

    $message = "";
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        require_once("model/usuarios_model.php");
        $datos = new Usuarios_model();
        $nombre = trim($_POST["nombre"] ?? '');
        $passwd = $_POST["passwd"] ?? '';

        if ($datos->login($nombre, $passwd)) {
            // Nuevo identificador de sesión al entrar (evita la fijación de sesión).
            session_regenerate_id(true);
            $_SESSION["nombre"] = $nombre;
            header("Location: index.php?controlador=productos&action=home");
            exit();
        }
        $message = "Usuario o contraseña incorrectos";
    }
    require_once("view/login_view.php");
}
