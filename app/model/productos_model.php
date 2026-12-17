<?php
class Productos_model
{
    private $db; // conexión con la base de datos

    // Campos que se guardan desde el formulario, en el orden de las consultas.
    private const CAMPOS = [
        'Referencia', 'Nombre', 'Enlace', 'EAN13', 'Resumen',
        'PrecioSinImpuestos', 'PrecioConImpuestos', 'PrecioMayorista',
        'IDFiscal', 'IDCategoria', 'IDMarca', 'Peso', 'URLImagen',
    ];
    private const TIPOS = 'sssssdddisids';

    public function __construct()
    {
        require_once("model/conectar.php");
        $this->db = Conectar::conexion();
    }

    // Lista de productos con el nombre de sus categorías, su marca y su IVA.
    // Si hay texto de búsqueda, filtra por producto (nombre, referencia o EAN),
    // por marca o por categoría. El texto va siempre como parámetro de la consulta.
    public function get_productos($busqueda = '', $tipo = 'producto')
    {
        $sql = "SELECT p.*,
                       GROUP_CONCAT(c.NombreCategoria ORDER BY c.NombreCategoria SEPARATOR ', ') AS categorias,
                       m.NombreMarca, i.PorcentajeImpuesto
                FROM productos p
                LEFT JOIN categoria c ON FIND_IN_SET(c.IDCategoria, p.IDCategoria) > 0
                LEFT JOIN marca m ON p.IDMarca = m.IDMarca
                LEFT JOIN impuestos i ON p.IDFiscal = i.IDImpuesto";
        $parametros = [];

        $busqueda = trim($busqueda);
        if ($busqueda !== '') {
            $like = '%' . $busqueda . '%';
            if ($tipo === 'marca') {
                $sql .= " WHERE m.NombreMarca LIKE ? GROUP BY p.IDProducto";
                $parametros = [$like];
            } elseif ($tipo === 'categoria') {
                // Se filtra después de agrupar para no perder el resto de categorías del producto.
                $sql .= " GROUP BY p.IDProducto HAVING categorias LIKE ?";
                $parametros = [$like];
            } else {
                $sql .= " WHERE p.Nombre LIKE ? OR p.Referencia LIKE ? OR p.EAN13 = ? GROUP BY p.IDProducto";
                $parametros = [$like, $like, $busqueda];
            }
        } else {
            $sql .= " GROUP BY p.IDProducto";
        }
        $sql .= " ORDER BY p.IDProducto";

        $stmt = $this->db->prepare($sql);
        if ($parametros) {
            $stmt->bind_param(str_repeat('s', count($parametros)), ...$parametros);
        }
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function get_producto($IDProducto)
    {
        $stmt = $this->db->prepare("SELECT * FROM productos WHERE IDProducto = ?");
        $stmt->bind_param("i", $IDProducto);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Listas para los desplegables del formulario.
    public function get_marcas()
    {
        return $this->db->query("SELECT IDMarca, NombreMarca FROM marca ORDER BY NombreMarca")->fetch_all(MYSQLI_ASSOC);
    }

    public function get_categorias()
    {
        return $this->db->query("SELECT IDCategoria, NombreCategoria FROM categoria ORDER BY NombreCategoria")->fetch_all(MYSQLI_ASSOC);
    }

    public function get_impuestos()
    {
        return $this->db->query("SELECT IDImpuesto, TipoImpuesto, PorcentajeImpuesto FROM impuestos ORDER BY IDImpuesto")->fetch_all(MYSQLI_ASSOC);
    }

    public function porcentaje_impuesto($IDImpuesto)
    {
        $stmt = $this->db->prepare("SELECT PorcentajeImpuesto FROM impuestos WHERE IDImpuesto = ?");
        $stmt->bind_param("i", $IDImpuesto);
        $stmt->execute();
        $fila = $stmt->get_result()->fetch_assoc();
        return $fila ? (float) $fila['PorcentajeImpuesto'] : null;
    }

    public function insertar_producto($datos)
    {
        $sql = "INSERT INTO productos (" . implode(', ', self::CAMPOS) . ")
                VALUES (" . implode(', ', array_fill(0, count(self::CAMPOS), '?')) . ")";
        $stmt = $this->db->prepare($sql);
        $valores = $this->valores($datos);
        $stmt->bind_param(self::TIPOS, ...$valores);
        return $stmt->execute();
    }

    public function actualizar_producto($IDProducto, $datos)
    {
        $sql = "UPDATE productos SET " . implode(' = ?, ', self::CAMPOS) . " = ? WHERE IDProducto = ?";
        $stmt = $this->db->prepare($sql);
        $valores = $this->valores($datos);
        $valores[] = (int) $IDProducto;
        $stmt->bind_param(self::TIPOS . 'i', ...$valores);
        return $stmt->execute();
    }

    public function eliminar_producto($IDProducto)
    {
        if (!is_numeric($IDProducto)) {
            return false;
        }
        $stmt = $this->db->prepare("DELETE FROM productos WHERE IDProducto = ?");
        $id = (int) $IDProducto;
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->affected_rows > 0;
    }

    private function valores($datos)
    {
        return array_map(fn ($campo) => $datos[$campo], self::CAMPOS);
    }
}
