<?php
// Funciones de seguridad compartidas por toda la aplicación.

// Escapa un valor antes de mostrarlo en HTML, para que el texto que guarda
// un usuario no se ejecute como código en el navegador de otro (XSS).
function e($valor): string
{
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

function usuario_conectado(): bool
{
    return isset($_SESSION['nombre']);
}

// Si no hay sesión iniciada, manda al login y no ejecuta nada más.
function exigir_sesion(): void
{
    if (!usuario_conectado()) {
        header('Location: index.php?controlador=usuarios&action=login');
        exit();
    }
}

// Token contra CSRF: cada formulario lo envía y el servidor comprueba que
// coincide con el de la sesión. Así otra web no puede enviar formularios
// en nombre de un usuario conectado.
function token_csrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function campo_csrf(): string
{
    return '<input type="hidden" name="csrf" value="' . e(token_csrf()) . '">';
}

function comprobar_csrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST'
        && !hash_equals(token_csrf(), (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(400);
        exit('Petición no válida. Recarga la página e inténtalo de nuevo.');
    }
}
