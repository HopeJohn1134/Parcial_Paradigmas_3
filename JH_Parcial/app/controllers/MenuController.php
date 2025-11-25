<?php

require_once dirname(__DIR__) . '/models/Producto.php';

class MenuController {
    private $db;
    private $productoModel;

    public function __construct($conexion) {
        $this->db = $conexion;
        $this->productoModel = new Producto($conexion);
    }

    public function index() {
        
        // buscar el filtro de categoría
        $categoria_id = isset($_GET['categoria']) ? $_GET['categoria'] : null;

        if ($categoria_id) {
            $productos = $this->productoModel->listarPorCategoria($categoria_id);
        } else {
            $productos = $this->productoModel->listar();
        }

       // cargar las vistas
        require_once dirname(__DIR__) . '/views/layouts/header.php';
        require_once dirname(__DIR__) . '/views/menu/index.php';
        require_once dirname(__DIR__) . '/views/layouts/footer.php';
    }
}
?>