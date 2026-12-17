<?php
// Controlador frontal: decide qué controlador y qué acción ejecutar según la URL
// (index.php?controlador=pedidos&action=editar).
//
// Solo se ejecutan las combinaciones de esta lista. Antes se ejecutaba cualquier
// función cuyo nombre viniera en la URL, incluidas funciones de PHP como phpinfo.
const RUTAS = [
    // controlador => [acción => ¿necesita sesión?]
    'home'      => ['home' => false],
    'usuarios'  => ['login' => false, 'desconectar' => true],
    'productos' => ['home' => true, 'insertar' => true, 'editar' => true, 'eliminar' => true],
    'pedidos'   => ['home' => true, 'insertar' => true, 'editar' => true, 'eliminar' => true],
];

$controller = $_GET['controlador'] ?? 'home';
$action = $_GET['action'] ?? 'home';

if (!isset(RUTAS[$controller][$action])) {
    http_response_code(404);
    echo '<div class="container mt-5 alert alert-warning text-center">Página no encontrada.</div>';
    return;
}

if (RUTAS[$controller][$action]) {
    exigir_sesion();
}
comprobar_csrf();

require_once("controller/{$controller}_controller.php");
$action();
