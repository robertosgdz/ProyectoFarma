<?php
class Conectar
{
    // Los datos de conexión se leen de variables de entorno (las define
    // docker-compose). Sin ellas, se usan los valores típicos de XAMPP.
    public static function conexion()
    {
        try {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

            $conexion = new mysqli(
                getenv('DB_HOST') ?: '127.0.0.1',
                getenv('DB_USER') ?: 'root',
                getenv('DB_PASSWORD') ?: '',
                getenv('DB_NAME') ?: 'proyectofarma'
            );
            $conexion->set_charset('utf8mb4');

            return $conexion;
        } catch (Exception $e) {
            // El detalle va al registro del servidor, no a la pantalla.
            error_log('Error de conexión: ' . $e->getMessage());
            die('No se ha podido conectar con la base de datos.');
        }
    }
}
