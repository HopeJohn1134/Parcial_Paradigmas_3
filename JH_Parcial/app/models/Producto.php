<?php

class Producto
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Obtener los productos |producto|nombre|categoría|
    public function listar()
    {
        $query = "SELECT p.*, c.nombre as nombre_categoria 
                  FROM jh_productos p
                  LEFT JOIN jh_categorias c ON p.categoria_id = c.id
                  ORDER BY p.nombre ASC";

        try {// se intenta preparar 
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(); // Devuelve un array con todos los productos
        } catch (PDOException $e) {
            echo "Error con la BD, está vacía o no se pudo obtener elementos de esta.";
            return []; // array vacío para no romper la web pero tengo que implementar algún manejo de errores
        }
    }

    // mostrar por categoría
    public function listarPorCategoria($categoria_id)
    {
        $query = "SELECT p.*, c.nombre as nombre_categoria 
                  FROM jh_productos p
                  LEFT JOIN jh_categorias c ON p.categoria_id = c.id
                  WHERE p.categoria_id = :cat_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':cat_id', $categoria_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function obtenerPorId($id)
    {
        $query = "SELECT * FROM jh_productos WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    //agregar producto
    public function crear($nombre, $descripcion, $precio, $categoria_id, $imagen)
    {
        $query = "INSERT INTO jh_productos (nombre, descripcion, precio, categoria_id, imagen) 
                  VALUES (:nombre, :descripcion, :precio, :categoria, :imagen)";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':descripcion', $descripcion);
        $stmt->bindParam(':precio', $precio);
        $stmt->bindParam(':categoria', $categoria_id);
        $stmt->bindParam(':imagen', $imagen);
        return $stmt->execute();
    }

    // Eliminar producto con boton eliminar
    public function eliminar($id)
    {
        $query = "DELETE FROM jh_productos WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }


    public function obtenerCategorias()
    {
        $query = "SELECT * FROM jh_categorias ORDER BY nombre ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>