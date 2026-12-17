<?php
class Usuarios_model
{
    private $db; // conexión con la base de datos

    public function __construct()
    {
        require_once("model/conectar.php");
        $this->db = Conectar::conexion();
    }

    // Devuelve true si el usuario existe y la contraseña coincide con su hash.
    // La consulta es preparada: lo que escribe el usuario nunca forma parte del SQL.
    public function login($nombre, $passwd)
    {
        $stmt = $this->db->prepare("SELECT passwd FROM usuarios WHERE nombre = ?");
        $stmt->bind_param("s", $nombre);
        $stmt->execute();
        $usuario = $stmt->get_result()->fetch_assoc();

        return $usuario !== null && password_verify($passwd, $usuario['passwd']);
    }
}
