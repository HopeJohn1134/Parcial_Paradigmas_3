<?php
require_once dirname(__DIR__) . '/models/Producto.php';

class AdminController
{
    private $productoModel;

    public function __construct($conexion)
    {
        if (!isset($_SESSION['usuario_rol']) || $_SESSION['usuario_rol'] !== 'admin') {
            header("Location: index.php?controller=auth&action=login");
            exit;
        }// verifico si es admin
        $this->productoModel = new Producto($conexion);
    }

    // Muestra la lista de productos (dashboard)
    public function index()
    {
        $productos = $this->productoModel->listar();

        require_once dirname(__DIR__) . '/views/layouts/header.php';
        require_once dirname(__DIR__) . '/views/admin/dashboard.php';
        require_once dirname(__DIR__) . '/views/layouts/footer.php';
    }

    // Eliminar por id
    public function eliminar()
    {
        if (isset($_GET['id'])) {
            $this->productoModel->eliminar($_GET['id']);
        }
        // Recargar paguina
        header("Location: index.php?controller=admin");
        exit;
    }

    public function crear()
    {
        $error = null;
        $categorias = $this->productoModel->obtenerCategorias();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = $_POST['nombre'];
            $descripcion = $_POST['descripcion'];
            $precio = $_POST['precio'];
            $categoria_id = $_POST['categoria_id'];

            $imagenNombre = 'placeholder.jpg'; // Imagen por defecto

            if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === 0) {
                $archivo = $_FILES['imagen'];
                $ext = pathinfo($archivo['name'], PATHINFO_EXTENSION);

                //armar el nombre del archivo
                $imagenNombre = uniqid('prod_') . '.' . $ext;

                $rutaDestino = dirname(__DIR__, 2) . '/public/img/' . $imagenNombre;
                move_uploaded_file($archivo['tmp_name'], $rutaDestino);
            }

            if ($this->productoModel->crear($nombre, $descripcion, $precio, $categoria_id, $imagenNombre)) {
                header("Location: index.php?controller=admin");
                exit;// guarda en la bd sino error
            } else {
                $error = "Error al guardar en la base de datos.";
            }
        }
        require_once dirname(__DIR__) . '/views/layouts/header.php';
        require_once dirname(__DIR__) . '/views/admin/formulario.php';
        require_once dirname(__DIR__) . '/views/layouts/footer.php';
    }
}
?>